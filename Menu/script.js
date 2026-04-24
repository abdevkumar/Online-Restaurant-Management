const openCartBtn = document.getElementById("open-cart");
const closeCartBtn = document.getElementById("close-cart");
const cartPanel = document.getElementById("cart-panel");
const cartItemsContainer = document.getElementById("cart-items");
const cartTotal = document.getElementById("cart-total");

let cart = JSON.parse(localStorage.getItem("cart")) || [];

function saveCart() {
  localStorage.setItem("cart", JSON.stringify(cart));
}

function renderCart() {
  cartItemsContainer.innerHTML = "";
  let total = 0;

  cart.forEach((item, index) => {
    total += item.price;

    const itemDiv = document.createElement("div");
    itemDiv.classList.add("cart-item");
    itemDiv.innerHTML = `
      <p><strong>${item.name}</strong></p>
      <p>Rs. ${item.price}</p>
      <button onclick="removeItem(${index})">Remove</button>
      <hr/>
    `;
    cartItemsContainer.appendChild(itemDiv);
  });

  cartTotal.textContent = total;
}

function removeItem(index) {
  cart.splice(index, 1);
  saveCart();
  renderCart();
}

document.querySelectorAll(".add-to-cart").forEach(button => {
  button.addEventListener("click", (e) => {
    const card = e.target.closest(".card");
    const name = card.querySelector("h3").textContent;
    const price = parseInt(name.split("Rs.")[1].trim());

    cart.push({ name: name.split(" - Rs.")[0].trim(), price });
    saveCart();
    renderCart();
    
  });
});

openCartBtn.addEventListener("click", () => {
  cartPanel.classList.add("open");
  renderCart();
});

closeCartBtn.addEventListener("click", () => {
  cartPanel.classList.remove("open");
});
document.getElementById("clear-cart").addEventListener("click", () => {
  if (confirm("Are you sure you want to clear the cart?")) {
    cart = [];
    saveCart();
    renderCart();
  }
});
document.getElementById("checkout-cart").addEventListener("click", () => {
  if (cart.length === 0) {
    alert("Your cart is empty!");
  } else {
    window.location.href = "checkout.html";
  }
});

