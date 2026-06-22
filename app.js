async function apiPost(url, data) {
  const res = await fetch(url, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(data),
  });

  return res.json();
}

async function apiGet(url) {
  const res = await fetch(url);
  return res.json();
}

function setMessage(id, text, ok = true) {
  const el = document.getElementById(id);

  if (el) {
    el.textContent = text;
    el.className = "message " + (ok ? "success" : "error");
  }
}

async function addToCart(productId, qty = 1) {
  // important
  const result = await apiPost("api/cart_add.php", {
    product_id: productId,
    quantity: qty,
  });

  if (result.success) {
    alert("Added to cart successfully!");
    return;
  }

  alert(result.message || "Please login before adding to cart.");

  if (result.login_required) {
    window.location.href = "login.html";
  }
}

async function logout() {
  await apiGet("api/logout.php");
  alert("Logged out successfully!");
  window.location.href = "blushbay.html";
}
