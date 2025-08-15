/* ---------- Simple In-Page Cart ---------- */
const CART_KEY = "sportzone_cart";
let cart = []; // {id, name, price, image, qty}

/* DOM refs */
const badge = document.getElementById("cart-count-badge");
const modal = document.getElementById("cartModal");
const listEl = document.getElementById("cartItems");



/* ---------- Page switch ---------- */
let pageHistory = ['home'];
function showPage(pageId) {
  const pages = document.querySelectorAll('.page');
  pages.forEach(p => p.classList.remove('active'));
  const target = document.getElementById(pageId + 'Page');
  if (target) target.classList.add('active');

  const backBtn = document.getElementById('backButton');
  if (pageId !== 'home') backBtn.classList.remove('hidden');
  else backBtn.classList.add('hidden');

  if (pageHistory[pageHistory.length - 1] !== pageId) pageHistory.push(pageId);
}

function goBack() {
  if (pageHistory.length > 1) {
    pageHistory.pop();
    const prev = pageHistory[pageHistory.length - 1];
    showPage(prev);
    if (pageHistory.length === 1) document.getElementById('backButton').classList.add('hidden');
  }
}

/* ---------- Cart core ---------- */
function saveCart() {
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
}

function loadCart() {
  try {
    const savedCart = localStorage.getItem(CART_KEY);
    cart = savedCart ? JSON.parse(savedCart) : [];
  } catch (e) {
    console.error("Error loading cart:", e);
    cart = [];
  }
}

function cartCount() {
  return cart.reduce((sum, it) => sum + it.qty, 0);
}

function cartTotal() {
  return cart.reduce((sum, it) => sum + it.price * it.qty, 0);
}

function updateBadge() {
  const count = cartCount();
  badge.textContent = count;
  badge.classList.toggle("hidden", count <= 0);
}

async function getStockData() {
  try {
    const response = await fetch('get_stock.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        products: cart.map(item => ({
          id: item.id,
          name: item.name
        }))
      })
    });

    // ตรวจสอบ Content-Type ก่อน parse JSON
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
      const text = await response.text();
      throw new Error(`Invalid response: ${text.substring(0, 100)}`);
    }

    const result = await response.json();
    
    if (!result?.success) {
      throw new Error(result?.error || 'Invalid response format');
    }

    return result.data || [];
  } catch (error) {
    console.error('Stock check failed:', error);
    // ส่งกลับ array ว่างและแสดงข้อความแจ้งผู้ใช้
    showToast('ไม่สามารถตรวจสอบสต็อกได้ โปรดลองใหม่', 'error');
    return [];
  }
}

// ฟังก์ชันแสดงการแจ้งเตือน
function showToast(message, type = 'info') {
  const toast = document.createElement('div');
  toast.textContent = message;
  toast.style.position = 'fixed';
  toast.style.bottom = '20px';
  toast.style.right = '20px';
  toast.style.padding = '12px 24px';
  toast.style.background = type === 'error' ? '#f44336' : '#4CAF50';
  toast.style.color = 'white';
  toast.style.borderRadius = '4px';
  toast.style.zIndex = '1000';
  document.body.appendChild(toast);
  
  setTimeout(() => {
    toast.remove();
  }, 5000);
}

async function renderCart() {
  if (!listEl) return;

  // Get username from PHP session
  const username = '<?php echo isset($_SESSION["username"]) ? htmlspecialchars($_SESSION["username"]) : "Guest"; ?>';
  
  let usernameDisplay = `<li style="font-weight: 600;">ยินดีต้อนรับ, ${username}!</li>`;

  if (cart.length === 0) {
    listEl.innerHTML = usernameDisplay + `<li style="padding:8px 0;color:#666;">ตะกร้าว่าง</li>`;
    updateBadge();
    saveCart();
    return;
  }

  try {
    const stockData = await getStockData();
    
    let cartItemsHTML = cart.map((it, idx) => {
      const product_stock = stockData?.find(p => p.id === it.id || p.name === it.name)?.stock || 0;
      const canIncrease = it.qty < product_stock;
      const isOutOfStock = product_stock <= 0;
      
      return `
        <li style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid #eee;">
          ${it.image ? `<img src="${it.image}" alt="${it.name}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">` : ""}
          <div style="flex:1;">
            <div style="font-weight:600;">${it.name}</div>
            <div style="font-size:12px;color:#666;">
              ฿${it.price.toLocaleString()} × ${it.qty}
              <div style="color:${isOutOfStock ? '#F44336' : (product_stock > 3 ? '#4CAF50' : '#FF9800')};font-size:11px;">
                สต็อกคงเหลือ: ${product_stock} ชิ้น
                ${isOutOfStock ? ' (สินค้าหมด)' : ''}
              </div>
            </div>
          </div>
          <div style="display:flex;align-items:center;gap:6px;">
            <button onclick="decreaseQty(${idx})" title="ลดจำนวน">−</button>
            <button onclick="increaseQty(${idx})" 
                    title="เพิ่มจำนวน" 
                    ${!canIncrease ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : ''}>＋</button>
            <button onclick="removeItem(${idx})" title="ลบออก">ลบ</button>
          </div>
        </li>
      `;
    }).join("");

    const hasOutOfStockItems = stockData?.some(p => {
      const cartItem = cart.find(i => i.id === p.id || i.name === p.name);
      return p.stock <= 0 || (cartItem && cartItem.qty > p.stock);
    });

    listEl.innerHTML = usernameDisplay + cartItemsHTML + `
      <li style="padding: 12px 0; display: flex; justify-content: space-between; font-weight: 700; border-top: 1px solid #e0e0e0; margin-top: 8px;">
          <span>รวมทั้งหมด</span>
          <span style="color: #333;">฿${cartTotal().toLocaleString()}</span>
        </li>
        <li style="padding: 12px 0; display: flex; gap: 12px; justify-content: flex-end;">
          <button onclick="clearCart()" 
                  style="padding: 8px 16px;
                        background: #f5f5f5;
                        color: #333;
                        border: 1px solid #ddd;
                        border-radius: 4px;
                        font-weight: 600;
                        cursor: not-allowed;
                        opacity: 0.7;
                        transition: all 0.2s;">
            ล้างตะกร้า
          </button>
          <button onclick="checkout()" 
                  class="checkout-button" 
                  style="padding: 8px 24px;
                        background: ${hasOutOfStockItems ? '#ccc' : '#000'};
                        color: white;
                        border: none;
                        border-radius: 4px;
                        font-weight: 600;
                        cursor: ${hasOutOfStockItems ? 'not-allowed' : 'pointer'};
                        opacity: ${hasOutOfStockItems ? '0.7' : '1'};
                        transition: all 0.2s;"
                  ${hasOutOfStockItems ? 'disabled' : ''}>
            ชำระเงิน
          </button>
        </li>
    `;
  } catch (error) {
    console.error("Error rendering cart:", error);
    // Fallback rendering without stock check
    listEl.innerHTML = usernameDisplay + cart.map((it, idx) => `
      <li style="padding: 12px 0; display: flex; justify-content: space-between; font-weight: 700; border-top: 1px solid #e0e0e0; margin-top: 8px;">
        <span>รวมทั้งหมด</span>
        <span style="color: #333;">฿${cartTotal().toLocaleString()}</span>
      </li>
      <li style="padding: 12px 0; display: flex; gap: 12px; justify-content: flex-end;">
        <button onclick="clearCart()" 
                style="padding: 8px 16px;
                      background: #f5f5f5;
                      color: #333;
                      border: 1px solid #ddd;
                      border-radius: 4px;
                      font-weight: 600;
                      cursor: not-allowed;
                      opacity: 0.7;
                      transition: all 0.2s;">
          ล้างตะกร้า
        </button>
        <button onclick="checkout()" 
                class="checkout-button" 
                style="padding: 8px 24px;
                      background: ${hasOutOfStockItems ? '#ccc' : '#000'};
                      color: white;
                      border: none;
                      border-radius: 4px;
                      font-weight: 600;
                      cursor: ${hasOutOfStockItems ? 'not-allowed' : 'pointer'};
                      opacity: ${hasOutOfStockItems ? '0.7' : '1'};
                      transition: all 0.2s;"
                ${hasOutOfStockItems ? 'disabled' : ''}>
          ชำระเงิน
        </button>
      </li>
    `).join("") + `
          <li style="padding: 16px 0;
                display: flex;
                justify-content: space-between;
                font-weight: 700;
                border-top: 1px solid #e0e0e0;
                margin-top: 8px;
                align-items: center;">
        <span style="font-size: 15px; color: #333;">รวมทั้งหมด</span>
        <span style="font-size: 18px; color: #000;">฿${cartTotal().toLocaleString()}</span>
          </li>
          <li style="padding: 12px 0;
                    display: flex;
                gap: 12px;
                justify-content: flex-end;
                border-top: 1px solid #f5f5f5;">
        <button onclick="clearCart()" 
                style="padding: 10px 18px;
                      background: transparent;
                      color: #333;
                      border: 1px solid #ddd;
                      border-radius: 6px;
                      font-weight: 600;
                      cursor: pointer;
                      transition: all 0.2s ease;
                      font-size: 14px;">
          ล้างตะกร้า
        </button>
        <button onclick="checkout()" 
                class="checkout-button"
                style="padding: 10px 24px;
                      background: #000;
                      color: white;
                      border: none;
                      border-radius: 6px;
                      font-weight: 600;
                      cursor: pointer;
                      transition: all 0.2s ease;
                      font-size: 14px;">
          ชำระเงิน
        </button>
      </li>
    `;
  }

  updateBadge();
  saveCart();
}

    async function checkout() {
  if (cart.length === 0) {
    alert("ตะกร้าว่าง!!! กรุณาเพิ่มสินค้าก่อน.");
    return;
  }

  try {
    // ตรวจสอบสต็อกก่อนชำระเงิน
    const stockData = await getStockData();
    const outOfStockItems = [];
    
    cart.forEach(item => {
      const product = stockData?.find(p => p.id === item.id || p.name === item.name);
      const stock = product?.stock || 0;
      
      if (item.qty > stock) {
        outOfStockItems.push({
          name: item.name,
          requested: item.qty,
          available: stock
        });
      }
    });

    if (outOfStockItems.length > 0) {
      const message = outOfStockItems.map(item => 
        `สินค้า "${item.name}" สต็อกไม่เพียงพอ (ต้องการ: ${item.requested}, มี: ${item.available})`
      ).join('\n');
      alert('ไม่สามารถชำระเงินได้:\n' + message);
      return;
    }

    // ส่งคำขอชำระเงิน
    const response = await fetch("update_stock.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json"
      },
      credentials: "include",
      body: JSON.stringify({
        items: cart.map(item => ({
          product_name: item.name,
          product_id: item.id,
          quantity: item.qty
        }))
      })
    });

    // ตรวจสอบ Content-Type
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
      const text = await response.text();
      console.error('Server returned:', text);
      throw new Error('เซิร์ฟเวอร์ส่งข้อมูลผิดรูปแบบ');
    }

    const result = await response.json();

    if (!result.success) {
      throw new Error(result.error || "การชำระเงินล้มเหลว");
    }

    alert(`ชำระเงินสำเร็จ ฿${cartTotal().toLocaleString()}\nขอบคุณที่ใช้บริการ!`);
    clearCart();
    closeCart();

  } catch (error) {
    console.error('Checkout error:', error);
    
    if (error.message.includes('Unauthorized')) {
      alert('กรุณาล็อกอินก่อนทำการชำระเงิน');
      window.location.href = 'login.php';
    } else {
      console.log(error.message,'errror')
      alert(`เกิดข้อผิดพลาด: ${error.message}\nโปรดลองอีกครั้งหรือติดต่อผู้ดูแลระบบ`);
    }
  }
}

/* ---------- Cart Actions ---------- */
function addToCart(name, price, image = "", id = null) {
  const key = id ?? name;
  const found = cart.find(it => it.id === key);
  
  if (found) {
    found.qty += 1;
  } else {
    cart.push({ 
      id: key, 
      name, 
      price: Number(price) || 0, 
      image, 
      qty: 1 
    });
  }

  renderCart();
}

async function increaseQty(index) {
  const product = cart[index];
  
  try {
    const stockData = await getStockData();
    const productStock = stockData?.find(p => p.id === product.id || p.name === product.name)?.stock || 0;
    
    if (product.qty < productStock) {
      cart[index].qty += 1;
      renderCart();
    } else {
      alert('ไม่สามารถเพิ่มจำนวนได้ เนื่องจากสต็อกไม่เพียงพอ');
    }
  } catch (error) {
    console.error('Error checking stock:', error);
    cart[index].qty += 1;
    renderCart();
  }
}

function decreaseQty(index) {
  if (cart[index].qty > 1) {
    cart[index].qty -= 1;
  } else {
    if (confirm("ต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?")) {
      cart.splice(index, 1);
    }
  }
  renderCart();
}

function removeItem(index) {
  if (confirm("แน่ใจว่าต้องการลบสินค้านี้ออกจากตะกร้า?")) {
    cart.splice(index, 1);
    renderCart();
  }
}

function clearCart() {
  if (cart.length === 0) return;
  
  if (confirm("ต้องการล้างตะกร้าทั้งหมดหรือไม่?")) {
    cart = [];
    renderCart();
  }
}

/* ---------- Modal ---------- */
function openCart() {
  renderCart();
  modal.classList.remove("hidden");
  document.body.style.overflow = "hidden"; // Prevent scrolling
}

function closeCart() {
  modal.classList.add("hidden");
  document.body.style.overflow = ""; // Restore scrolling
}

// Close modal when clicking outside
modal.addEventListener('click', (e) => {
  if (e.target === modal) {
    closeCart();
  }
});

/* ---------- Auto-wire buttons ---------- */
function wireAddToCartButtons() {
  document.querySelectorAll("[data-add-to-cart]").forEach(btn => {
    btn.addEventListener("click", () => {
      const name = btn.getAttribute("data-name") || "สินค้า";
      const price = Number(btn.getAttribute("data-price") || 0);
      const image = btn.getAttribute("data-image") || "";
      const id = btn.getAttribute("data-id") || name;
      addToCart(name, price, image, id);
      
      // Show feedback
      const feedback = document.createElement('div');
      feedback.textContent = `เพิ่ม ${name} ลงตะกร้าแล้ว!`;
      feedback.style.position = 'fixed';
      feedback.style.bottom = '20px';
      feedback.style.left = '50%';
      feedback.style.transform = 'translateX(-50%)';
      feedback.style.backgroundColor = '#4CAF50';
      feedback.style.color = 'white';
      feedback.style.padding = '10px 20px';
      feedback.style.borderRadius = '4px';
      feedback.style.zIndex = '1000';
      document.body.appendChild(feedback);
      
      setTimeout(() => {
        feedback.style.transition = 'opacity 0.5s';
        feedback.style.opacity = '0';
        setTimeout(() => feedback.remove(), 500);
      }, 2000);
    });
  });
}

/* ---------- Initialize ---------- */
document.addEventListener("DOMContentLoaded", () => {
  showPage('home');
  loadCart();
  updateBadge();
  wireAddToCartButtons();
});