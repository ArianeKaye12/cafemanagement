<?php
include '../db_connect.php';
$uploadsDir = '../uploads/';
$uploadsWeb = '../uploads/';

// =============================
// ADD CATEGORY
// =============================
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $type = $_POST['type'];
    $image = '';

    if (!empty($_FILES['image']['name'])) {
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $filename;
        }
    }

    $stmt = $conn->prepare("INSERT INTO Category (Name, Image, Type) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $image, $type);
    $stmt->execute();
    header("Location: menu_management.php");
    exit();
}

// =============================
// EDIT CATEGORY
// =============================
if (isset($_POST['edit_category'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $type = $_POST['type'];
    $image = $_POST['old_image'];

    if (!empty($_FILES['image']['name'])) {
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $filename;
        }
    }

    $stmt = $conn->prepare("UPDATE Category SET Name=?, Type=?, Image=? WHERE CategoryID=?");
    $stmt->bind_param("sssi", $name, $type, $image, $id);
    $stmt->execute();
    header("Location: menu_management.php");
    exit();
}

// =============================
// DELETE CATEGORY
// =============================
if (isset($_GET['delete_category'])) {
    $id = $_GET['delete_category'];
    $conn->query("DELETE FROM Category WHERE CategoryID=$id");
    header("Location: menu_management.php");
    exit();
}

// =============================
// ADD MENU ITEM
// =============================
if (isset($_POST['add_item'])) {
    $category_id = $_POST['category_id'];
    $category_type = $_POST['category_type'] ?? '';
    $name = trim($_POST['name']);
    $image = '';
    $size_type = $_POST['size_type'] ?? 'single'; // 'sizes', 'single', 'none'

    if (!empty($_FILES['image']['name'])) {
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $image = $filename;
        }
    }

    // handle insertion depending on size_type
    if ($size_type === 'sizes') {
        $medium_price = is_numeric($_POST['medium_price']) ? floatval($_POST['medium_price']) : null;
        $large_price = is_numeric($_POST['large_price']) ? floatval($_POST['large_price']) : null;
        $stmt = $conn->prepare("INSERT INTO MenuItem (CategoryID, Name, Image, MediumPrice, LargePrice, Price) VALUES (?, ?, ?, ?, ?, NULL)");
        $stmt->bind_param("issdd", $category_id, $name, $image, $medium_price, $large_price);
    } elseif ($size_type === 'single') {
        $price = is_numeric($_POST['price']) ? floatval($_POST['price']) : null;
        $stmt = $conn->prepare("INSERT INTO MenuItem (CategoryID, Name, Image, MediumPrice, LargePrice, Price) VALUES (?, ?, ?, NULL, NULL, ?)");
        $stmt->bind_param("issd", $category_id, $name, $image, $price);
    } else { // none
        $stmt = $conn->prepare("INSERT INTO MenuItem (CategoryID, Name, Image, MediumPrice, LargePrice, Price) VALUES (?, ?, ?, NULL, NULL, NULL)");
        $stmt->bind_param("iss", $category_id, $name, $image);
    }
    $stmt->execute();
    $stmt->close();

    header("Location: menu_management.php?category_id=$category_id");
    exit();
}

// =============================
// EDIT MENU ITEM
// =============================
if (isset($_POST['edit_item'])) {
    $item_id = $_POST['item_id'];
    $category_id = $_POST['category_id'];
    $category_type = $_POST['category_type'] ?? '';
    $name = trim($_POST['name']);
    $image = $_POST['old_image'] ?? '';
    $size_type = $_POST['size_type'] ?? 'single';

    // handle new upload
    if (!empty($_FILES['image']['name'])) {
        $filename = basename($_FILES['image']['name']);
        $targetFile = $uploadsDir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            if (!empty($image) && file_exists($uploadsDir . $image)) {
                @unlink($uploadsDir . $image);
            }
            $image = $filename;
        }
    }

    if ($size_type === 'sizes') {
        $medium_price = is_numeric($_POST['medium_price']) ? floatval($_POST['medium_price']) : null;
        $large_price = is_numeric($_POST['large_price']) ? floatval($_POST['large_price']) : null;
        $stmt = $conn->prepare("UPDATE MenuItem SET Name=?, Image=?, MediumPrice=?, LargePrice=?, Price=NULL WHERE ItemID=?");
        $stmt->bind_param("ssddi", $name, $image, $medium_price, $large_price, $item_id);
    } elseif ($size_type === 'single') {
        $price = is_numeric($_POST['price']) ? floatval($_POST['price']) : null;
        $stmt = $conn->prepare("UPDATE MenuItem SET Name=?, Image=?, Price=?, MediumPrice=NULL, LargePrice=NULL WHERE ItemID=?");
        $stmt->bind_param("ssdi", $name, $image, $price, $item_id);
    } else { // none
        $stmt = $conn->prepare("UPDATE MenuItem SET Name=?, Image=?, Price=NULL, MediumPrice=NULL, LargePrice=NULL WHERE ItemID=?");
        $stmt->bind_param("ssi", $name, $image, $item_id);
    }
    $stmt->execute();
    $stmt->close();

    header("Location: menu_management.php?category_id=" . intval($category_id));
    exit();
}

// =============================
// DELETE MENU ITEM
// =============================
if (isset($_GET['delete_item'])) {
    $id = $_GET['delete_item'];
    $category_id = $_GET['category_id'];
    $conn->query("DELETE FROM MenuItem WHERE ItemID=$id");
    header("Location: menu_management.php?category_id=$category_id");
    exit();
}

// =============================
// FETCH DATA
// =============================
$categories = $conn->query("SELECT * FROM Category ORDER BY Name ASC");
$selectedCategory = null;
$items = [];

if (isset($_GET['category_id'])) {
    $cid = $_GET['category_id'];
    $selectedCategory = $conn->query("SELECT * FROM Category WHERE CategoryID=$cid")->fetch_assoc();
    $items = $conn->query("SELECT * FROM MenuItem WHERE CategoryID=$cid");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu Management</title>
<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #e8f8ec, #c7efcf);
    display: flex;
    height: 100vh;
    color: #1b4332;
}

/* SIDEBAR */
.sidebar {
    width: 25%;
    background: #d8f3dc;
    padding: 20px;
    overflow-y: auto;
    border-right: 3px solid #b7e4c7;
    box-shadow: 3px 0 8px rgba(0,0,0,0.1);
}
.sidebar h2 {
    text-align: center;
    color: #1b4332;
    font-weight: 600;
}

/* CATEGORY CARDS */
.category-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 15px;
    margin-bottom: 18px;
    text-align: center;
    box-shadow: 0 8px 18px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid #cce3de;
    position: relative;
}
.category-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 12px 24px rgba(82,183,136,0.3);
}
.cat-img {
    width: 100%;
    height: 130px;
    border-radius: 12px;
    object-fit: cover;
    background: #e9f5ef;
    margin-bottom: 10px;
}
.cat-info h4 {
    font-size: 16px;
    font-weight: 600;
    color: #2d6a4f;
    margin: 8px 0;
}
.cat-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
}
.small-btn {
    border: none;
    padding: 7px 14px;
    border-radius: 8px;
    color: #fff;
    font-weight: 500;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.3s;
}
.edit { background: #52b788; }
.del { background: #d9534f; }
.small-btn:hover { transform: scale(1.05); }

/* ADD CATEGORY BUTTON */
.dashed-box {
    border: 2px dashed #52b788;
    border-radius: 14px;
    padding: 16px;
    text-align: center;
    font-weight: 600;
    color: #2d6a4f;
    cursor: pointer;
    transition: all 0.3s;
    background: #f8fff9;
}
.dashed-box:hover {
    background: #d9f7e3;
    transform: scale(1.04);
}

/* MAIN CONTENT */
.main {
    flex-grow: 1;
    padding: 30px;
    overflow-y: auto;
}
.main h2 {
    color: #2d6a4f;
    font-weight: 700;
}

/* MENU GRID - force 4 per row */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}
.menu-item {
    background: #ffffff;
    border-radius: 18px;
    padding: 14px;
    text-align: center;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #cce3de;
}
.menu-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 24px rgba(82,183,136,0.3);
}
.menu-item img {
    width: 100%;
    height: 130px;
    border-radius: 12px;
    object-fit: cover;
    margin-bottom: 10px;
}
.menu-item h4 {
    color: #1b4332;
    font-size: 15px;
    margin: 6px 0;
}

/* MODAL DESIGN */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
    justify-content: center;
    align-items: center;
}
.modal-content {
    background: linear-gradient(145deg, #ffffff, #eafaf1);
    border-radius: 18px;
    width: 380px;
    padding: 30px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.25);
    animation: slideUp 0.5s ease;
}
.modal-content h3 {
    text-align: center;
    color: #1b4332;
    margin-bottom: 20px;
}
.modal-content input,
.modal-content select {
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    border: 1.8px solid #b7e4c7;
    margin-bottom: 15px;
    background: #f6fff9;
    transition: all 0.3s;
}
.modal-content input:focus,
.modal-content select:focus {
    border-color: #52b788;
    box-shadow: 0 0 6px #95d5b2;
}
.modal-content button {
    padding: 10px 20px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    margin-right: 8px;
    font-weight: 600;
}
.modal-content button[name="add_category"],
.modal-content button[name="edit_category"],
.modal-content button[name="add_item"] {
    background: #52b788;
    color: white;
}
.modal-content button[type="button"] {
    background: #d9534f;
    color: white;
}
.modal-content button:hover {
    transform: translateY(-2px);
}

/* Animation */
@keyframes slideUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>
</head>

<body>
<div class="sidebar">
    <h2>Categories</h2>
    <?php while($c=$categories->fetch_assoc()): ?>
    <div class="category-card" onclick="window.location='?category_id=<?= $c['CategoryID']?>'">
        <?php if($c['Image'] && file_exists($uploadsDir.$c['Image'])): ?>
            <img src="<?= $uploadsWeb.$c['Image']?>" class="cat-img">
        <?php else: ?>
            <div class="cat-img" style="display:flex;align-items:center;justify-content:center;color:#999;">No Img</div>
        <?php endif; ?>
        <div class="cat-info"><h4><?= htmlspecialchars($c['Name']) ?></h4></div>
        <div class="cat-buttons">
            <button class="small-btn edit" onclick="event.stopPropagation(); openEditCategory(<?= $c['CategoryID']?>,'<?= htmlspecialchars($c['Name'])?>','<?= $c['Type']?>')">Edit</button>
            <a href="?delete_category=<?= $c['CategoryID']?>" onclick="return confirm('Delete category?')">
                <button class="small-btn del" onclick="event.stopPropagation();">Delete</button>
            </a>
        </div>
    </div>
    <?php endwhile; ?>
    <div class="dashed-box" onclick="openAddCategory()">+ Add Category</div>
</div>

<div class="main">
    <?php if($selectedCategory): ?>
        <h2><?= htmlspecialchars($selectedCategory['Name']) ?> Items</h2>
        <div class="menu-grid">
        <?php while($i=$items->fetch_assoc()): ?>
            <div class="menu-item">
                <?php if($i['Image'] && file_exists($uploadsDir.$i['Image'])): ?>
                    <img src="<?= $uploadsWeb.$i['Image']?>" alt="<?= htmlspecialchars($i['Name']) ?>">
                <?php else: ?>
                    <div style="height:130px;background:#f3f3f3;display:flex;align-items:center;justify-content:center;color:#999;border-radius:10px;">No Img</div>
                <?php endif; ?>

                <h4><?= htmlspecialchars($i['Name']) ?></h4>

                <div class="item-actions" style="margin-top:18px;">
                    <!-- Edit button (passes prices & image to modal for editing) -->
                    <button class="small-btn edit"
                        onclick="event.stopPropagation(); openEditItem(<?= json_encode($i['ItemID']) ?>, <?= json_encode($selectedCategory['CategoryID']) ?>, <?= json_encode($selectedCategory['Type']) ?>, <?= json_encode($i['Name']) ?>, <?= json_encode($i['MediumPrice']) ?>, <?= json_encode($i['LargePrice']) ?>, <?= json_encode($i['Price']) ?>, <?= json_encode($i['Image']) ?>)">
                        Edit
                    </button>

                    <!-- Delete button -->
                    <a href="?delete_item=<?= $i['ItemID']?>&category_id=<?= $selectedCategory['CategoryID']?>" onclick="return confirm('Delete item?')">
                        <button class="small-btn del" onclick="event.stopPropagation();">Delete</button>
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
        <div class="dashed-box" onclick="openAddItem(<?= $selectedCategory['CategoryID']?>,'<?= $selectedCategory['Type']?>')">+ Add Item</div>
        </div>
    <?php else: ?>
        <h2>Select a Category to view items</h2>
    <?php endif; ?>
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" class="modal">
  <div class="modal-content">
    <h3>Add Category</h3>
    <form method="POST" enctype="multipart/form-data">
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Type</label>
      <select name="type" required>
        <option value="Food">Food</option>
        <option value="Drinks">Drinks</option>
      </select>
      <label>Image</label>
      <input type="file" name="image" accept="image/*">
      <button name="add_category">Add</button>
      <button type="button" onclick="closeModal()">Cancel</button>
    </form>
  </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" class="modal">
  <div class="modal-content">
    <h3>Edit Category</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="editCatID">
      <input type="hidden" name="old_image" id="editOldImage">
      <label>Name</label>
      <input type="text" name="name" id="editCatName" required>
      <label>Type</label>
      <select name="type" id="editCatType" required>
        <option value="Food">Food</option>
        <option value="Drinks">Drinks</option>
      </select>
      <label>Image</label>
      <input type="file" name="image" accept="image/*">
      <button name="edit_category">Update</button>
      <button type="button" onclick="closeModal()">Cancel</button>
    </form>
  </div>
</div>

<!-- Add Item Modal: include category_type and size_type selection for Drinks -->
<div id="addItemModal" class="modal">
  <div class="modal-content">
    <h3>Add Menu Item</h3>
    <form method="POST" enctype="multipart/form-data" id="addItemForm">
      <input type="hidden" name="category_id" id="itemCatID">
      <input type="hidden" name="category_type" id="itemCatType">
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Image</label>
      <input type="file" name="image" accept="image/*">
      <div id="priceFields"></div>
      <button name="add_item">Add</button>
      <button type="button" onclick="closeModal()">Cancel</button>
    </form>
  </div>
</div>

<!-- Edit Item Modal: add size_type hidden input -->
<div id="editItemModal" class="modal">
  <div class="modal-content">
    <h3>Edit Menu Item</h3>
    <form method="POST" enctype="multipart/form-data" id="editItemForm">
      <input type="hidden" name="item_id" id="editItemID">
      <input type="hidden" name="category_id" id="editItemCatID">
      <input type="hidden" name="category_type" id="editItemCatType">
      <input type="hidden" name="old_image" id="editOldImage">
      <input type="hidden" name="size_type" id="editSizeType">
      <label>Name</label>
      <input type="text" name="name" id="editItemName" required>
      <label>Image</label>
      <input type="file" name="image" accept="image/*">
      <div id="editPriceFields"></div>
      <button name="edit_item">Update</button>
      <button type="button" onclick="closeModal()">Cancel</button>
    </form>
  </div>
</div>

<script>
function openAddCategory(){document.getElementById('addCategoryModal').style.display='flex';}
function openEditCategory(id,name,type){
    document.getElementById('editCategoryModal').style.display='flex';
    document.getElementById('editCatID').value=id;
    document.getElementById('editCatName').value=name;
    document.getElementById('editCatType').value=type;
}
function openAddItem(id,type){
    document.getElementById('addItemModal').style.display='flex';
    document.getElementById('itemCatID').value=id;
    document.getElementById('itemCatType').value=type;
    const div=document.getElementById('priceFields');
    if(type==='Drinks'){
        div.innerHTML =
            `<label>Size type</label>
             <select id="addSizeType" name="size_type" onchange="renderAddPriceFields(this.value)">
                <option value="sizes">Sizes (M/L)</option>
                <option value="single">Single Price</option>
                <option value="none">No Price</option>
             </select>
             <div id="addPriceSub"></div>`;
        renderAddPriceFields('sizes');
    } else {
        div.innerHTML=`<label>Price</label><input type="number" step="0.01" name="price" required>`;
    }
}

function renderAddPriceFields(sizeType){
    const sub=document.getElementById('addPriceSub');
    if(sizeType==='sizes'){
        sub.innerHTML = `<label>Medium Price</label><input type="number" step="0.01" name="medium_price" required>
                         <label>Large Price</label><input type="number" step="0.01" name="large_price" required>`;
    } else if(sizeType==='single'){
        sub.innerHTML = `<label>Price</label><input type="number" step="0.01" name="price" required>`;
    } else {
        sub.innerHTML = ''; // no price inputs
    }
}

function openEditItem(itemId, categoryId, categoryType, name, mediumPrice, largePrice, price, image) {
    document.getElementById('editItemModal').style.display = 'flex';
    document.getElementById('editItemID').value = itemId;
    document.getElementById('editItemCatID').value = categoryId;
    document.getElementById('editItemCatType').value = categoryType;
    document.getElementById('editOldImage').value = image || '';
    document.getElementById('editItemName').value = name || '';

    const div = document.getElementById('editPriceFields');

    // determine size_type from existing values
    let sizeType = 'none';
    if ((mediumPrice !== null && mediumPrice !== '') || (largePrice !== null && largePrice !== '')) {
        sizeType = 'sizes';
    } else if (price !== null && price !== '') {
        sizeType = 'single';
    } else {
        sizeType = 'none';
    }
    document.getElementById('editSizeType').value = sizeType;

    if (categoryType === 'Drinks') {
        // render selector and subfields
        div.innerHTML =
            `<label>Size type</label>
             <select id="editSizeTypeSelect" name="size_type" onchange="renderEditPriceFields(this.value)">
                <option value="sizes">Sizes (M/L)</option>
                <option value="single">Single Price</option>
                <option value="none">No Price</option>
             </select>
             <div id="editPriceSub"></div>`;
        document.getElementById('editSizeTypeSelect').value = sizeType;
        renderEditPriceFields(sizeType, mediumPrice, largePrice, price);
    } else {
        div.innerHTML = `<label>Price</label><input type="number" step="0.01" name="price" value="${price!==null?price:''}" required>`;
    }
}

function renderEditPriceFields(sizeType, mediumPrice='', largePrice='', price=''){
    const sub=document.getElementById('editPriceSub');
    if(sizeType==='sizes'){
        sub.innerHTML = `<label>Medium Price</label><input type="number" step="0.01" name="medium_price" value="${mediumPrice!==null?mediumPrice:''}" required>
                         <label>Large Price</label><input type="number" step="0.01" name="large_price" value="${largePrice!==null?largePrice:''}" required>`;
    } else if(sizeType==='single'){
        sub.innerHTML = `<label>Price</label><input type="number" step="0.01" name="price" value="${price!==null?price:''}" required>`;
    } else {
        sub.innerHTML = '';
    }
}

function closeModal(){document.querySelectorAll('.modal').forEach(m=>m.style.display='none');}
</script>
</body>
</html>
