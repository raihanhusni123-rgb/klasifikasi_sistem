import os
import json
import joblib


# ==========================================================
# LOKASI MODEL
# ==========================================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

MODEL_FILE = os.path.join(
    BASE_DIR,
    "random_forest_model.pkl"
)


# ==========================================================
# CEK MODEL
# ==========================================================

if not os.path.exists(MODEL_FILE):

    print(json.dumps({
        "status": False,
        "message": "File random_forest_model.pkl tidak ditemukan."
    }))

    raise SystemExit(1)


# ==========================================================
# LOAD MODEL
# ==========================================================

try:

    model = joblib.load(MODEL_FILE)

except Exception as error:

    print(json.dumps({
        "status": False,
        "message": "Model gagal dimuat.",
        "error": str(error)
    }))

    raise SystemExit(1)


# ==========================================================
# INFORMASI RANDOM FOREST
# ==========================================================

trees = model.estimators_

n_estimators = len(trees)


# ==========================================================
# NAMA FEATURE
# ==========================================================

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


# ==========================================================
# FUNGSI MEMBACA DECISION TREE
# ==========================================================

def read_tree(tree):

    tree_structure = tree.tree_

    nodes = []

    for node_id in range(tree_structure.node_count):

        feature_index = tree_structure.feature[node_id]

        if feature_index >= 0 and feature_index < len(FEATURES):

            feature_name = FEATURES[feature_index]

        else:

            feature_name = None


        left_child = tree_structure.children_left[node_id]
        right_child = tree_structure.children_right[node_id]


        is_leaf = (
            left_child == right_child
        )


        node_data = {

            "node_id":
                int(node_id),

            "feature":
                feature_name,

            "feature_index":
                int(feature_index),

            "threshold":
                None
                if is_leaf
                else float(
                    tree_structure.threshold[node_id]
                ),

            "gini":
                float(
                    tree_structure.impurity[node_id]
                ),

            "samples":
                int(
                    tree_structure.n_node_samples[node_id]
                ),

            "left_child":
                int(left_child),

            "right_child":
                int(right_child),

            "is_leaf":
                bool(is_leaf)

        }


        # ==================================================
        # NILAI KELAS PADA NODE
        # ==================================================

        values = tree_structure.value[node_id][0]

        class_index = int(
            values.argmax()
        )

        if class_index < len(model.classes_):

            predicted_class = str(
                model.classes_[class_index]
            )

        else:

            predicted_class = None


        node_data["class"] = predicted_class


        nodes.append(node_data)


    return {

        "node_count":
            int(tree_structure.node_count),

        "max_depth":
            int(tree_structure.max_depth),

        "nodes":
            nodes

    }


# ==========================================================
# BACA SEMUA TREE
# ==========================================================

tree_data = []


for index, tree in enumerate(trees):

    information = read_tree(tree)

    tree_data.append({

        "tree_id":
            index + 1,

        "node_count":
            information["node_count"],

        "max_depth":
            information["max_depth"],

        "nodes":
            information["nodes"]

    })


# ==========================================================
# HASIL AKHIR
# ==========================================================

result = {

    "status":
        True,

    "model": {

        "n_estimators":
            n_estimators,

        "classes":
            [
                str(value)
                for value in model.classes_
            ],

        "n_features":
            len(FEATURES),

        "features":
            FEATURES

    },

    "trees":
        tree_data

}


# ==========================================================
# OUTPUT JSON
# ==========================================================

print(
    json.dumps(
        result,
        ensure_ascii=False
    )
)