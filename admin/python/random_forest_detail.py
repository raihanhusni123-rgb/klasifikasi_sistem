import os
import json
import joblib
import numpy as np
import mysql.connector
from collections import Counter

# ============================================================
# KONFIGURASI
# ============================================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

MODEL_FILE = os.path.join(
    BASE_DIR,
    "..",
    "..",
    "model",
    "random_forest_model.pkl"
)

OUTPUT_FILE = os.path.join(
    BASE_DIR,
    "random_forest_detail.json"
)

# ============================================================
# 9 FITUR PENELITIAN
# ============================================================

FEATURES = [
    "kondisi_driver",
    "ketepatan_waktu",
    "sikap_driver",
    "kenyamanan_berkendara",
    "komunikasi",
    "harga",
    "keamanan_berkendara",
    "aturan_berkendara",
    "kondisi_kendaraan"
]

# ============================================================
# KONFIGURASI DATABASE
# ============================================================

DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "db_ojek_random_forest"
}

TEST_IDS_FILE = os.path.join(BASE_DIR, "test_ids.json")

# ============================================================
# LOAD MODEL
# ============================================================

if not os.path.exists(MODEL_FILE):
    print(json.dumps({
        "status": False,
        "message": "Model Random Forest tidak ditemukan.",
        "model_file": MODEL_FILE
    }, ensure_ascii=False))

    raise SystemExit


model = joblib.load(MODEL_FILE)

# ============================================================
# INFORMASI MODEL
# ============================================================

n_estimators = len(model.estimators_)

try:
    n_features = model.n_features_in_
except Exception:
    n_features = len(FEATURES)

try:
    classes = [str(x) for x in model.classes_]
except Exception:
    classes = []

# ============================================================
# BOOTSTRAP SAMPLING
# ============================================================

bootstrap_data = []

# Cek apakah model menyediakan estimators_samples_
has_bootstrap_info = hasattr(model, "estimators_samples_")

if has_bootstrap_info:

    for tree_index, sample_indices in enumerate(
        model.estimators_samples_,
        start=1
    ):

        sample_indices = np.asarray(sample_indices)

        total_samples = len(sample_indices)

        unique_indices, counts = np.unique(
            sample_indices,
            return_counts=True
        )

        unique_samples = len(unique_indices)

        duplicate_samples = total_samples - unique_samples

        # ====================================================
        # Sampel training yang tidak terpilih
        # ====================================================

        # Karena terdapat 400 data training dengan index 0-399
        all_training_indices = np.arange(400)

        unused_indices = np.setdiff1d(
            all_training_indices,
            unique_indices
        )

        unused_samples = len(unused_indices)

        # Sampel yang muncul lebih dari satu kali
        duplicate_detail = []

        for idx, count in zip(unique_indices, counts):

            if count > 1:
                duplicate_detail.append({
                    "training_index": int(idx),
                    "frequency": int(count)
                })

        bootstrap_data.append({
            "tree_id": tree_index,
            "total_samples": int(total_samples),
            "unique_samples": int(unique_samples),
            "duplicate_samples": int(duplicate_samples),
            "unused_samples": int(unused_samples),
            "unused_detail": [
                int(idx) for idx in unused_indices
            ],
            "duplicate_detail": duplicate_detail
        })

else:

    bootstrap_data.append({
        "message": (
            "Informasi bootstrap sample tidak tersedia "
            "secara langsung pada model ini."
        )
    })

# ============================================================
# DECISION TREE DAN FITUR YANG DIPILIH
# ============================================================

tree_data = []

for tree_index, tree in enumerate(
    model.estimators_,
    start=1
):

    tree_structure = tree.tree_

    nodes = []

    for node_id in range(
        tree_structure.node_count
    ):

        feature_index = int(
            tree_structure.feature[node_id]
        )

        left_child = int(
            tree_structure.children_left[node_id]
        )

        right_child = int(
            tree_structure.children_right[node_id]
        )

        is_leaf = (
            left_child == right_child
        )

        # ----------------------------------------------------
        # Fitur yang benar-benar dipilih pada node
        # ----------------------------------------------------

        if (
            feature_index >= 0
            and feature_index < len(FEATURES)
        ):

            selected_feature = FEATURES[
                feature_index
            ]

        else:

            selected_feature = None

        # ----------------------------------------------------
        # Informasi node
        # ----------------------------------------------------

        if is_leaf:
            threshold = None
        else:
            threshold = float(
                tree_structure.threshold[node_id]
            )

        gini = float(
            tree_structure.impurity[node_id]
        )

        samples = int(
            tree_structure.n_node_samples[node_id]
        )

        # ----------------------------------------------------
        # Kelas hasil node
        # ----------------------------------------------------

        values = tree_structure.value[node_id][0]

        class_index = int(
            np.argmax(values)
        )

        if (
            class_index >= 0
            and class_index < len(model.classes_)
        ):
            predicted_class = str(
                model.classes_[class_index]
            )
        else:
            predicted_class = None

        nodes.append({

            "node_id": node_id,

            "feature_index": feature_index,

            "selected_feature": selected_feature,

            "threshold": threshold,

            "gini": gini,

            "samples": samples,

            "left_child": left_child,

            "right_child": right_child,

            "is_leaf": bool(is_leaf),

            "predicted_class": predicted_class
        })

    # --------------------------------------------------------
    # Fitur yang digunakan oleh tree
    # --------------------------------------------------------

    used_features = []

    for node in nodes:

        feature = node["selected_feature"]

        if (
            feature is not None
            and feature not in used_features
        ):

            used_features.append(feature)

    tree_data.append({

        "tree_id": tree_index,

        "node_count": int(
            tree_structure.node_count
        ),

        "max_depth": int(
            tree_structure.max_depth
        ),

        "used_features": used_features,

        "nodes": nodes

    })

# ============================================================
# MAJORITY VOTING
# ============================================================

majority_voting_data = []

try:

    # --------------------------------------------------------
    # Membaca test_ids.json
    # --------------------------------------------------------

    if not os.path.exists(TEST_IDS_FILE):
        raise FileNotFoundError(
            "File test_ids.json tidak ditemukan."
        )

    with open(
        TEST_IDS_FILE,
        "r",
        encoding="utf-8"
    ) as file:

        test_data = json.load(file)

    test_ids = test_data["test_ids"]

    test_ids = [
        int(x)
        for x in test_ids
    ]

    # --------------------------------------------------------
    # Koneksi database
    # --------------------------------------------------------

    conn = mysql.connector.connect(
        **DB_CONFIG
    )

    cursor = conn.cursor(
        dictionary=True
    )

    # --------------------------------------------------------
    # Mengambil data testing
    # --------------------------------------------------------

    placeholders = ",".join(
        ["%s"] * len(test_ids)
    )

    query = f"""
        SELECT
            id,
            nama_driver,
            kondisi_driver,
            ketepatan_waktu,
            sikap_driver,
            kenyamanan_berkendara,
            komunikasi,
            harga,
            keamanan_berkendara,
            aturan_berkendara,
            kondisi_kendaraan,
            label
        FROM tbl_kuesioner
        WHERE id IN ({placeholders})
        ORDER BY id ASC
    """

    cursor.execute(
        query,
        test_ids
    )

    testing_rows = cursor.fetchall()

    # --------------------------------------------------------
    # Prediksi setiap data testing
    # --------------------------------------------------------

    for row in testing_rows:

        X_test = np.array([
            [
                float(row[feature])
                for feature in FEATURES
            ]
        ])

        # ----------------------------------------------------
        # Prediksi dari masing-masing Decision Tree
        # ----------------------------------------------------

        tree_predictions = []

        for tree_index, tree in enumerate(
            model.estimators_,
            start=1
        ):

            prediction_index = int(
                tree.predict(X_test)[0]
            )

            prediction_class = str(
                model.classes_[prediction_index]
            )

            tree_predictions.append(
                prediction_class
            )

        # ----------------------------------------------------
        # Menghitung jumlah voting
        # ----------------------------------------------------

        voting_count = Counter(
            tree_predictions
        )

        voting_baik = voting_count.get(
            "Baik",
            0
        )

        voting_cukup_baik = voting_count.get(
            "Cukup Baik",
            0
        )

        voting_kurang_baik = voting_count.get(
            "Kurang Baik",
            0
        )

        # ----------------------------------------------------
        # Majority Voting
        # ----------------------------------------------------

        majority_class = max(
            voting_count,
            key=voting_count.get
        )

        # ----------------------------------------------------
        # Persentase voting
        # ----------------------------------------------------

        total_tree = len(
            tree_predictions
        )

        percentage_baik = (
            voting_baik /
            total_tree
        ) * 100

        percentage_cukup_baik = (
            voting_cukup_baik /
            total_tree
        ) * 100

        percentage_kurang_baik = (
            voting_kurang_baik /
            total_tree
        ) * 100

        # ----------------------------------------------------
        # Simpan hasil
        # ----------------------------------------------------

        majority_voting_data.append({

            "id": int(row["id"]),

            "nama_driver": str(
                row["nama_driver"]
            ),

            "label_aktual": (
                str(row["label"])
                if row["label"] is not None
                else None
            ),

            "total_tree": int(
                total_tree
            ),

            "voting": {

                "Baik": int(
                    voting_baik
                ),

                "Cukup Baik": int(
                    voting_cukup_baik
                ),

                "Kurang Baik": int(
                    voting_kurang_baik
                )

            },

            "persentase": {

                "Baik": round(
                    percentage_baik,
                    2
                ),

                "Cukup Baik": round(
                    percentage_cukup_baik,
                    2
                ),

                "Kurang Baik": round(
                    percentage_kurang_baik,
                    2
                )

            },

            "hasil_majority_voting": (
                majority_class
            ),

            "tree_predictions": tree_predictions

        })

    cursor.close()
    conn.close()

except Exception as e:

    majority_voting_data = {

        "available": False,

        "message": str(e)

    }

# ============================================================
# RINGKASAN FITUR
# ============================================================

feature_usage = {}

for feature in FEATURES:

    feature_usage[feature] = 0

for tree in tree_data:

    for feature in tree["used_features"]:

        if feature in feature_usage:
            feature_usage[feature] += 1

# ============================================================
# HASIL AKHIR
# ============================================================

result = {

    "status": True,

    "model": {

        "n_estimators": int(
            n_estimators
        ),

        "n_features": int(
            n_features
        ),

        "training_features": FEATURES,

        "classes": classes,

        "bootstrap": bool(
            getattr(
                model,
                "bootstrap",
                False
            )
        ),

        "max_features": str(
            getattr(
                model,
                "max_features",
                "unknown"
            )
        )

    },

    "bootstrap_sampling": {

        "available": bool(
            has_bootstrap_info
        ),

        "trees": bootstrap_data

    },

    "feature_selection": {

        "total_features": len(FEATURES),

        "features": FEATURES,

        "feature_usage_by_tree": feature_usage

    },

        "majority_voting": {
        "available": True,
        "total_testing_data": (
            len(majority_voting_data)
            if isinstance(
                majority_voting_data,
                list
            )
            else 0
        ),
        "total_tree": int(n_estimators),
        "data": majority_voting_data
    },

    "decision_trees": tree_data

}

# ============================================================
# SIMPAN JSON
# ============================================================

with open(
    OUTPUT_FILE,
    "w",
    encoding="utf-8"
) as file:

    json.dump(
        result,
        file,
        ensure_ascii=False,
        indent=4
    )

print(
    json.dumps(
        {
            "status": True,
            "message": "Detail Random Forest berhasil dibuat.",
            "output": OUTPUT_FILE,
            "total_tree": n_estimators
        },
        ensure_ascii=False
    )
)
print("MODEL CLASSES:", model.classes_)