<?php
include 'db_connect.php';
$uploadsDir = __DIR__ . '/uploads/';
$uploadsWeb = 'uploads/';

// fetch categories
$categories = $conn->query("SELECT * FROM Category ORDER BY Name ASC");

// selected category and its items
$selected_category = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;
$items = null;
$catName = null;
if ($selected_category) {
    $stmt = $conn->prepare("SELECT * FROM Category WHERE CategoryID = ?");
    $stmt->bind_param("i", $selected_category);
    $stmt->execute();
    $cres = $stmt->get_result();

    // store full category row for later use (JS needs category Type)
    $selectedCategory = null;
    if ($cres && $r = $cres->fetch_assoc()) {
        $selectedCategory = $r;
        $catName = $r['Name'];
    }
    $stmt->close();

    $stmt2 = $conn->prepare("SELECT * FROM MenuItem WHERE CategoryID = ? ORDER BY ItemID ASC");
    $stmt2->bind_param("i", $selected_category);
    $stmt2->execute();
    $items = $stmt2->get_result();
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Menu - Customer</title>
<style>
:root{--accent:#2d6a4f;--card:#fff}
body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#f6faf8;color:#0b3b2e;display:flex;min-height:100vh}
.sidebar{width:300px;background:linear-gradient(180deg,#eaf7ee,#ddf3e6);padding:20px;box-shadow:2px 0 8px rgba(0,0,0,0.05);overflow:auto}
.sidebar h2{text-align:center;margin:0 0 16px;color:var(--accent)}
.cat{background:var(--card);border-radius:12px;padding:12px;margin-bottom:12px;cursor:pointer;display:flex;gap:10px;align-items:center;border:1px solid #e1efe3}
.cat img{width:72px;height:56px;object-fit:cover;border-radius:8px}
.cat .name{font-weight:600;color:var(--accent)}
.cat .type{font-size:12px;color:#557a66}
.cat:hover{transform:translateY(-3px);box-shadow:0 8px 18px rgba(45,106,79,0.08)}
.main{flex:1;padding:28px;overflow:auto}
.header{display:flex;justify-content:space-between;align-items:center}
.header h1{margin:0;color:var(--accent)}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:18px}
.card{background:var(--card);border-radius:12px;padding:12px;text-align:center;border:1px solid #e6efe7;display:flex;flex-direction:column;align-items:center;min-height:200px}
.card img{width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:10px}
.card h3{margin:6px 0 4px;font-size:15px;color:#0b3b2e}
.price{font-weight:700;color:var(--accent);font-size:14px;margin-top:auto}
@media (max-width:1100px){.grid{grid-template-columns:repeat(3,1fr)} .sidebar{width:240px}}
@media (max-width:800px){body{flex-direction:column} .sidebar{width:100%;box-shadow:none} .grid{grid-template-columns:repeat(2,1fr)}}
@media (max-width:480px){.grid{grid-template-columns:repeat(1,1fr)}}
.empty{height:120px;display:flex;align-items:center;justify-content:center;color:#9aaea0;background:#fbfdfb;border-radius:8px}

/* ENTRY SCREEN */
#entryScreen {
  position:fixed; inset:0;
  /* make fully opaque and cover background so underlying design is not visible */
  background: #0b3b2e; /* solid brand color */
  display:flex; align-items:center; justify-content:center; z-index:99999; color:#fff; flex-direction:column;
}
.entry-box { background:rgba(255,255,255,0.06); padding:32px; border-radius:14px; text-align:center; width:420px; max-width:92%; }
.entry-box h2{margin:0 0 18px; font-size:22px; letter-spacing:1px}
.entry-actions { display:flex; gap:20px; justify-content:center; margin-top:12px; }
.entry-btn { flex:1; padding:18px 12px; border-radius:12px; cursor:pointer; font-weight:800; font-size:18px; border:2px solid rgba(255,255,255,0.12); }
.entry-btn.kiosk { background:#fff; color:#1b4332; box-shadow:0 8px 20px rgba(0,0,0,0.12); }
.entry-btn.delivery { background:transparent; color:#fff; border-color:rgba(255,255,255,0.28); }
.entry-sub { margin-top:10px; font-size:13px; opacity:0.9; }

/* CART / CHECKOUT */
#cartBtn { position:fixed; right:18px; bottom:18px; background:var(--accent); color:#fff; border-radius:26px; padding:12px 16px; font-weight:700; cursor:pointer; z-index:999; box-shadow:0 8px 20px rgba(0,0,0,0.2); display:flex; gap:10px; align-items:center; }
#cartCount { background:#fff; color:var(--accent); width:26px; height:26px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; }
.modal-inline { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:10000; align-items:center; justify-content:center; }
.modal-inline .box { background:#fff; color:#0b3b2e; padding:18px; border-radius:10px; width:420px; max-width:92%; }
.item-controls { margin-top:12px; display:flex; gap:8px; justify-content:center; align-items:center; }
.add-btn { padding:10px 14px; border-radius:8px; background:#2d6a4f; color:#fff; border:none; cursor:pointer; font-weight:700; }

/* small order summary */
.order-line { display:flex; justify-content:space-between; margin:6px 0; font-size:14px; }

/* Item modal (kiosk-like) */
#itemModal {
  display:none; position:fixed; inset:0;
  background:rgba(0,0,0,0.7); z-index:100000;
  align-items:center; justify-content:center;
}
.item-modal-content {
  background:#fff; color:#0b3b2e;
  padding:18px; border-radius:12px; width:90%; max-width:600px;
  box-shadow:0 8px 20px rgba(0,0,0,0.2);
}
.item-modal-content h2 {
  margin:0 0 12px; font-size:18px; font-weight:600;
}
.item-modal-content img {
  width:100%; height:auto; border-radius:8px;
  margin-bottom:12px;
}
.item-modal-content .size-option {
  display:inline-block; padding:12px 18px;
  border:2px solid #e6efe7; border-radius:12px;
  margin-right:10px; cursor:pointer; font-weight:700; font-size:15px;
  background:#fff;color:#1b4332;
  box-shadow:0 6px 12px rgba(0,0,0,0.06);
}
.item-modal-content .size-option.selected {
  background:var(--accent); color:#fff; border-color:var(--accent);
}
.item-modal-content .addon-option {
  display:inline-flex; gap:8px; align-items:center; padding:10px 12px;
  border:2px solid #f0f0f0; border-radius:12px; margin:6px 6px 0 0; cursor:pointer;
  font-weight:600; font-size:13px;
}
.item-modal-content .addon-option.selected {
  background:var(--accent); color:#fff; border-color:var(--accent);
}
.item-modal-content .qty-controls {
  display:flex; align-items:center;
  margin-top:12px; gap:8px;
}
.item-modal-content .qty-controls button {
  padding:8px 12px; border-radius:8px;
  background:#2d6a4f; color:#fff; border:none;
  cursor:pointer; font-weight:700;
}
.item-modal-content .price {
  font-size:18px; font-weight:700;
  margin-top:12px; text-align:right;
}
.item-modal-actions {
  margin-top:16px; display:flex; gap:12px;
  justify-content:flex-end;
}
.item-modal-actions button {
  padding:10px 14px; border-radius:8px;
  cursor:pointer; font-weight:700;
}
.item-modal-actions .cancel-btn {
  background:#f0f0f0; color:#0b3b2e;
  border:1px solid #ddd;
}
.item-modal-actions .add-btn {
  background:var(--accent); color:#fff;
  border:none;
}

/* Divider between sections */
.item-modal-divider {
  height: 1px;
  background: linear-gradient(90deg, #e6efe7, #dfeff0);
  margin: 14px 0;
  border-radius: 2px;
}

/* Add-ons container — no scroll, just fits */
.addons-section {
  padding-top: 8px;
  margin-top: 10px;
  overflow: hidden;              /* hide overflow */
  box-sizing: border-box;
}

/* Grid layout: 3 add-ons per row */
.addons-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);  /* 3 per row */
  gap: 20px;  /* Increased gap between add-ons */
  margin-top: 16px;
  width: 100%;
  box-sizing: border-box;
  padding: 10px;  /* Increased padding around grid */
  min-height: 240px; /* Match the image height */
}

/* Add-on chips — larger size and more spacing */
.addon-chip {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 12px;  /* More space between text and price */
  padding: 16px 20px;  /* More padding inside chips */
  margin: 2px;  /* Small margin for better separation */
  border-radius: 10px;
  border: 2px solid #f0f0f0;
  background: #fff;
  cursor: pointer;
  font-weight: 600;
  font-size: 13px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.04);
  width: 100%;
  text-align: center;
  transition: all 0.2s ease;
  white-space: nowrap;
}


.addon-chip:hover {
  background: #f3f8f3;
  border-color: #cde6d2;
}

.addon-chip.selected {
  background: var(--accent);
  color: #fff;
  border-color: var(--accent);
}

/* Price inside the chip */
.addon-chip .chip-price {
  font-size: 12px;
  opacity: 0.95;
  margin-left: 4px;
  font-weight: 700;
}

/* Mobile: 2 per row */
@media (max-width: 480px) {
  .addons-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}


</style>
</head>
<body>

<!-- ENTRY SCREEN -->
<div id="entryScreen">
  <div class="entry-box">
    <h2>How will you order?</h2>
    <div class="entry-actions">
      <button class="entry-btn kiosk" onclick="showWalkInOptions()">WALK‑IN</button>
      <button class="entry-btn delivery" onclick="startMode('delivery')">DELIVERY</button>
    </div>
    <div class="entry-sub">Tap to continue</div>
  </div>
</div>

<!-- Walk-in Options Modal -->
<div id="walkInModal" class="modal-inline" style="display:none;z-index:999999;">
  <div class="entry-box" style="background:rgba(255,255,255,0.95);color:#0b3b2e;">
    <h2>Select Dining Option</h2>
    <div class="entry-actions">
      <button class="entry-btn kiosk" onclick="startMode('dine-in')" style="background:var(--accent)">DINE-IN</button>
      <button class="entry-btn kiosk" onclick="startMode('take-out')" style="background:var(--accent)">TAKE-OUT</button>
    </div>
    <div class="entry-sub">
      <button onclick="closeWalkInModal()" style="margin-top:15px;padding:8px 20px;border-radius:8px;border:1px solid #ccc;background:transparent;cursor:pointer;">
        Back
      </button>
    </div>
  </div>
</div>

<div class="sidebar">
    <h2>Menu Categories</h2>
    <?php while ($c = $categories->fetch_assoc()):
        $imgFile = !empty($c['Image']) ? $c['Image'] : '';
        $imgPath = ($imgFile && file_exists($uploadsDir . $imgFile)) ? $uploadsWeb . $imgFile : null;
    ?>
    <div class="cat" onclick="location.href='?category_id=<?php echo intval($c['CategoryID']); ?>'">
        <?php if ($imgPath): ?>
            <img src="<?php echo htmlspecialchars($imgPath); ?>" alt="">
        <?php else: ?>
            <div style="width:72px;height:56px;border-radius:8px;background:#f0f7f2;display:flex;align-items:center;justify-content:center;color:#8aa89a;font-size:12px">No Img</div>
        <?php endif; ?>
        <div>
            <div class="name"><?php echo htmlspecialchars($c['Name']); ?></div>
            <div class="type"><?php echo htmlspecialchars($c['Type']); ?></div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div class="main">
    <!-- header: show current mode + change button -->
    <div class="header">
        <h1><?php echo $catName ? htmlspecialchars($catName) : 'Select a category'; ?></h1>
        <div style="display:flex;gap:12px;align-items:center">
            <div style="color:#4b7a67;font-weight:600" id="headerHint"><?php echo $catName ? 'Showing items' : ''; ?></div>
            <!-- mode indicator + change button -->
            <div id="modeIndicator" style="font-size:13px;color:#274c3a;display:flex;align-items:center;gap:8px;">
                <span style="font-weight:700;color:#1b4332">Mode:</span>
                <span id="currentModeDisplay" style="padding:6px 10px;border-radius:8px;background:#e6f4ea;color:#14532d;font-weight:700">—</span>
                <button id="changeModeBtn" onclick="changeMode()" style="padding:6px 8px;border-radius:8px;border:1px solid #cfead9;background:#fff;cursor:pointer;font-weight:600;">Change</button>
            </div>
        </div>
    </div>

    <?php if ($selected_category): ?>
        <?php if ($items && $items->num_rows > 0): ?>
            <div class="grid">
                <?php while ($it = $items->fetch_assoc()):
                    $itImg = !empty($it['Image']) ? $it['Image'] : '';
                    $itPath = ($itImg && file_exists($uploadsDir . $itImg)) ? $uploadsWeb . $itImg : null;
                    // prepare JS-safe values (add category_name)
                    $jsItem = [
                        'id' => (int)$it['ItemID'],
                        'name' => $it['Name'],
                        'img' => $itPath,
                        'price' => $it['Price'] !== null ? (float)$it['Price'] : null,
                        'medium' => $it['MediumPrice'] !== null ? (float)$it['MediumPrice'] : null,
                        'large' => $it['LargePrice'] !== null ? (float)$it['LargePrice'] : null,
                        'category_type' => $selectedCategory['Type'] ?? '',
                        'category_name' => $selectedCategory['Name'] ?? '' // <-- added
                    ];
                ?>
                <div class="card" role="button"
                     onclick='openItemModal(<?php echo json_encode($jsItem, JSON_HEX_APOS|JSON_HEX_QUOT); ?>)'>
                    <?php if ($itPath): ?>
                        <img src="<?php echo htmlspecialchars($itPath); ?>" alt="<?php echo htmlspecialchars($it['Name']); ?>">
                    <?php else: ?>
                        <div class="empty">No image</div>
                    <?php endif; ?>

                    <h3><?php echo htmlspecialchars($it['Name']); ?></h3>

                    <!-- Price hidden on grid as requested (no price visible here) -->

                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="margin-top:24px;color:#557a66">No items in this category.</p>
        <?php endif; ?>
    <?php else: ?>
        <p style="margin-top:24px;color:#557a66">Please select a category on the left to view its items.</p>
    <?php endif; ?>
</div>

<!-- Item modal (kiosk-like) -->
<div id="itemModal" class="modal-inline" style="display:none">
  <div class="box" style="max-width:760px;width:95%;">
    <div style="display:flex;gap:24px;flex-direction:column;">
      <!-- Item details container -->
      <div style="display:flex;gap:24px;align-items:flex-start;">
        <!-- Item image -->
        <div style="width:45%;min-width:180px;">
          <img id="modalImg" src="" alt=""
            style="width:100%;height:240px;object-fit:cover;border-radius:8px;border:1px solid #eee">
        </div>

        <!-- Item details -->
        <div style="flex:1">
          <h2 id="modalName" style="margin:0 0 8px"></h2>

          <!-- Sizes area (kiosk buttons) -->
          <div id="modalSizes" style="margin-bottom:8px"></div>

          <!-- Quantity + Price -->
          <div style="display:flex;gap:8px;align-items:center;margin-top:10px">
            <div>
              <label style="font-size:13px">Qty</label>
              <div style="display:flex;gap:6px;align-items:center;margin-top:6px">
                <button type="button" onclick="changeModalQty(-1)" style="padding:6px 10px;border-radius:6px">-</button>
                <div id="modalQty" style="min-width:30px;text-align:center">1</div>
                <button type="button" onclick="changeModalQty(1)" style="padding:6px 10px;border-radius:6px">+</button>
              </div>
            </div>
            <div style="margin-left:auto;text-align:right">
              <div style="font-size:13px;color:#556a60">Price</div>
              <div id="modalPrice" style="font-weight:800;font-size:18px">₱0.00</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Divider -->
      <div class="item-modal-divider" role="separator" aria-hidden="true"></div>

      <!-- Add-ons section (now as full width section) -->
      <div id="modalAddonsWrapper" class="addons-section">
        <div style="font-weight:700;margin-bottom:12px;">Add-ons</div>
        <div id="modalAddons" class="addons-grid"></div>
      </div>

      <!-- Buttons -->
      <div style="display:flex;gap:10px;margin-top:16px;">
        <button class="cancel-btn" onclick="closeItemModal()">Cancel</button>
        <button class="add-btn" onclick="addModalItemToCart()" style="margin-left:auto;">Add to cart</button>
      </div>
    </div>
  </div>
</div>


<!-- Add: registration modal for delivery -->
<div id="registerModal" class="modal-inline">
  <div class="box">
    <h3>Register for Delivery</h3>
    <form id="registerForm" onsubmit="event.preventDefault(); saveRegistration();">
      <label>Full name</label>
      <input type="text" id="regName" required style="width:100%;padding:8px;margin:6px 0;border-radius:6px;border:1px solid #ccc;">
      <label>Phone</label>
      <input type="text" id="regPhone" required style="width:100%;padding:8px;margin:6px 0;border-radius:6px;border:1px solid #ccc;">
      <label>Address</label>
      <textarea id="regAddress" required style="width:100%;padding:8px;margin:6px 0;border-radius:6px;border:1px solid #ccc;"></textarea>
      <div style="text-align:right;margin-top:8px;">
        <button type="button" onclick="closeRegister()" style="margin-right:8px;padding:8px 12px;border-radius:6px;">Cancel</button>
        <button type="submit" style="padding:8px 12px;border-radius:6px;background:#2d6a4f;color:#fff;border:none;">Save & Continue</button>
      </div>
    </form>
  </div>
</div>

<!-- Cart floating button -->
<div id="cartBtn" onclick="openCheckout()" style="display:none">
  <span id="cartCount">0</span>
  Cart
</div>

<!-- Checkout modal -->
<div id="checkoutModal" class="modal-inline">
  <div class="box" id="checkoutBox">
    <h3>Checkout</h3>
    <div id="checkoutItems" style="max-height:300px;overflow:auto;margin-bottom:8px;"></div>
    <div style="text-align:right;font-weight:700;margin-bottom:10px;">Total: ₱<span id="checkoutTotal">0.00</span></div>

    <div id="checkoutActions" style="text-align:right">
      <button onclick="closeCheckout()" style="margin-right:8px;padding:8px 12px;border-radius:6px;">Cancel</button>
      <button onclick="submitOrder()" style="padding:8px 12px;border-radius:6px;background:#2d6a4f;color:#fff;border:none;">Place Order</button>
    </div>
  </div>
</div>

<!-- Order confirmation modal -->
<div id="orderConfirmModal" class="modal-inline">
  <div class="box" id="confirmBox">
    <h3>Order Confirmed</h3>
    <div id="confirmText"></div>
    <div style="margin-top:12px;text-align:center">
      <img id="confirmQR" src="" alt="QR" style="width:180px;height:180px;border-radius:6px;border:1px solid #eee">
    </div>
    <div style="text-align:right;margin-top:10px;">
      <button onclick="closeOrderConfirm()" style="padding:8px 12px;border-radius:6px;">Close</button>
    </div>
  </div>
</div>

<script>
// MODE & REGISTRATION
let mode = null; // 'dine-in', 'take-out', or 'delivery'

function showWalkInOptions() {
  document.getElementById('walkInModal').style.display = 'flex';
}

function closeWalkInModal() {
  document.getElementById('walkInModal').style.display = 'none';
}

// On load: check stored mode (session) and hide entry screen if already selected in this browser tab/session
document.addEventListener('DOMContentLoaded', function(){
  // use sessionStorage (per tab) so fresh runs show entry screen
  const stored = sessionStorage.getItem('cafesys_mode');
  const es = document.getElementById('entryScreen');
  const cb = document.getElementById('cartBtn');
  updateModeDisplay(stored);
  if(stored){
    mode = stored;
    if(es) es.style.display = 'none';
    if(cb) cb.style.display = 'flex';
  } else {
    // ensure entry screen is visible on fresh load
    if(es) es.style.display = 'flex';
    if(cb) cb.style.display = 'none';
  }
});

function startMode(m){
  mode = m;
  // persist selection for this session only (doesn't survive new browser tab)
  try{ sessionStorage.setItem('cafesys_mode', m); }catch(e){}
  // Hide both entry screen and walk-in modal
  document.getElementById('entryScreen').style.display = 'none';
  document.getElementById('walkInModal').style.display = 'none';
  updateModeDisplay(m);
  if (mode === 'delivery') {
    const customer = JSON.parse(localStorage.getItem('cafesys_customer') || 'null');
    if (!customer) openRegister();
  }
  document.getElementById('cartBtn').style.display = 'flex';
}

function updateModeDisplay(m){
  const el = document.getElementById('currentModeDisplay');
  if(!el) return;
  if(m === 'dine-in') el.textContent = 'DINE-IN';
  else if(m === 'take-out') el.textContent = 'TAKE-OUT';
  else if(m === 'delivery') el.textContent = 'DELIVERY';
  else el.textContent = '—';
}

// Allow changing/resetting mode (shows entry screen again)
function changeMode(){
  try{ sessionStorage.removeItem('cafesys_mode'); }catch(e){}
  mode = null;
  updateModeDisplay(null);
  // hide cart until a mode is selected again
  const cb = document.getElementById('cartBtn');
  if(cb) cb.style.display = 'none';
  const es = document.getElementById('entryScreen');
  if(es) es.style.display = 'flex';
}

// Addon price map (fixed)
const ADDONS = [
  { id: 'pearls', label: 'Pearls', price: 20 },
  { id: 'nata', label: 'Nata', price: 20 },
  { id: 'coffee_jelly', label: 'Coffee jelly', price: 25 },
  { id: 'crushed_oreo', label: 'Crushed Oreo', price: 20 },
  { id: 'cream_cheese', label: 'Cream cheese/cheesecake', price: 30 },
  { id: 'strawberry_pop', label: 'Strawberry popping bobba', price: 20 },
  { id: 'extra_matcha', label: 'Extra matcha shot', price: 40 },
  { id: 'extra_coffee', label: 'Extra coffee shot', price: 40 }
];

// categories that get add-ons
const ADDON_CATEGORIES = ['COFFEE','MILKTEA','LEMONADE & FRUIT JUICES'];

// Modal state
let modalItem = null;
let modalQtyVal = 1;
let modalSelectedSize = null; // 'M','L','S' or null
let modalSelectedAddons = new Set();

// open item modal with item object {id,name,img,price,medium,large,category_type,category_name}
function openItemModal(item){
  modalItem = item;
  modalQtyVal = 1;
  modalSelectedSize = null;
  modalSelectedAddons.clear();

  document.getElementById('modalName').textContent = item.name || '';
  document.getElementById('modalImg').src = item.img || '';
  document.getElementById('modalQty').textContent = modalQtyVal;

  const sizesDiv = document.getElementById('modalSizes');
  sizesDiv.innerHTML = '';

  const catName = (item.category_name || '').toUpperCase();
  const showAddons = (item.category_type === 'Drinks') && ADDON_CATEGORIES.includes(catName);

  // Render sizes if any size prices exist (medium/large), else if single price show Single
  const sizeOptions = [];
  if (item.medium !== null) sizeOptions.push({ key:'M', label:'Medium', price:item.medium });
  if (item.large !== null) sizeOptions.push({ key:'L', label:'Large', price:item.large });
  if (sizeOptions.length === 0 && item.price !== null) sizeOptions.push({ key:'S', label:'Single', price:item.price });
  if (sizeOptions.length === 0) sizeOptions.push({ key:'S', label:'Single', price:0 });

  // create big buttons
  sizeOptions.forEach((s, idx) => {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'size-option' + (idx===0 ? ' selected' : '');
    btn.dataset.key = s.key;
    btn.dataset.price = s.price;
    btn.textContent = s.label;
    btn.onclick = function(){
      // toggle selection
      document.querySelectorAll('.size-option').forEach(b=>b.classList.remove('selected'));
      this.classList.add('selected');
      modalSelectedSize = this.dataset.key;
      updateModalPrice();
    };
    sizesDiv.appendChild(btn);
    if(idx===0) modalSelectedSize = s.key;
  });

  // add-ons
  const addonsWrapper = document.getElementById('modalAddonsWrapper');
  if(showAddons){
    addonsWrapper.style.display = 'block';
    renderAddonsForModal(item);
  } else {
    addonsWrapper.style.display = 'none';
  }

  updateModalPrice();
  document.getElementById('itemModal').style.display = 'flex';
}

// render add-ons into new chips and handle toggle (replaces previous addon rendering code)
function renderAddonsForModal(item){
  const addonsContainer = document.getElementById('modalAddons');
  addonsContainer.innerHTML = '';
  // ADDONS is the existing array of addon objects
  ADDONS.forEach(a=>{
    const chip = document.createElement('div');
    chip.className = 'addon-chip';
    chip.dataset.addonId = a.id;
    chip.dataset.addonPrice = a.price;
    chip.innerHTML = `<span>${a.label}</span><span class="chip-price">₱${a.price}</span>`;
    chip.addEventListener('click', function(){
      const id = this.dataset.addonId;
      if(this.classList.contains('selected')){
        this.classList.remove('selected');
        modalSelectedAddons.delete(id);
      } else {
        this.classList.add('selected');
        modalSelectedAddons.add(id);
      }
      updateModalPrice();
    });
    addonsContainer.appendChild(chip);
  });
}

// change quantity
function changeModalQty(delta){
  modalQtyVal = Math.max(1, modalQtyVal + delta);
  document.getElementById('modalQty').textContent = modalQtyVal;
  updateModalPrice();
}

// compute current modal price based on selected size and addons
function updateModalPrice(){
  if(!modalItem) return;
  let base = 0;
  // find selected size element
  const sel = document.querySelector('.size-option.selected');
  if(sel){
    base = parseFloat(sel.dataset.price || 0);
  } else if(modalItem.price !== null){
    base = parseFloat(modalItem.price || 0);
  }
  // addons sum
  let addonsSum = 0;
  modalSelectedAddons.forEach(id=>{
    const a = ADDONS.find(x=>x.id===id);
    if(a) addonsSum += a.price;
  });

  const total = (base + addonsSum) * modalQtyVal;
  document.getElementById('modalPrice').textContent = '₱' + total.toFixed(2);
}

// close modal
function closeItemModal(){
  document.getElementById('itemModal').style.display = 'none';
  // reset modal state
  modalItem = null; modalQtyVal = 1; modalSelectedSize = null; modalSelectedAddons.clear();
}

// add current modal selection to cart
function addModalItemToCart(){
  if(!modalItem) return;
  // determine base price from selected size
  const sel = document.querySelector('.size-option.selected');
  let base = sel ? parseFloat(sel.dataset.price || 0) : (modalItem.price !== null ? parseFloat(modalItem.price) : 0);
  // addons
  const addonsArray = Array.from(modalSelectedAddons);
  let addonsSum = 0;
  addonsArray.forEach(id=>{
    const a = ADDONS.find(x=>x.id===id);
    if(a) addonsSum += a.price;
  });
  const unitPrice = base + addonsSum;
  const qty = modalQtyVal || 1;

  // descriptive name
  let desc = modalItem.name;
  if(sel) desc += ' (' + sel.textContent + ')';
  if(addonsArray.length) desc += ' + ' + addonsArray.join(',');

  const varKey = modalItem.id + '|' + (sel ? sel.dataset.key : '') + '|' + addonsArray.join(',');

  if(!cart[varKey]) cart[varKey] = {id: modalItem.id, name: desc, qty:0, price: unitPrice, k:varKey};
  cart[varKey].qty += qty;
  updateCartUI();
  closeItemModal();
}

// ensure interactions update price
document.addEventListener('click', function(e){
  if(e.target && e.target.closest('.addon-option')) updateModalPrice();
});

</script>

</body>
</html>
