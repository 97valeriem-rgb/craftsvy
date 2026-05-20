let cart = 0;

function addToCart() {
  cart++;
  document.getElementById("cartCount").innerText = cart;
}

/* WISHLIST */
function addToWishlist(el) {
  el.style.color = "red";
}

/* SEARCH */
function searchItems() {
  let input = document.getElementById("search").value.toLowerCase();
  let items = document.querySelectorAll(".item");

  items.forEach(item => {
    let name = item.getAttribute("data-name");
    item.style.display = name.includes(input) ? "block" : "none";
  });
}

/* DARK MODE */
function toggleDark() {
  document.body.classList.toggle("dark");
}