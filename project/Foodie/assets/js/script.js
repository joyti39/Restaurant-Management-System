'use strict';

/**
 * PRELOAD
 */
const preloader = document.querySelector("[data-preaload]");
window.addEventListener("load", () => {
  if (preloader) preloader.classList.add("loaded");
  document.body.classList.add("loaded");
});

/**
 * Signup and Login Handling
 */
const isSignupPage = window.location.pathname.includes('signup.html');
const signupForm = document.getElementById('signup-form');

if (signupForm && isSignupPage) {
  const passwordInput = document.getElementById('password-input');
  const repeatPasswordInput = document.getElementById('repeat-password-input');

  const validatePasswordRequirements = () => {
    const password = passwordInput.value;
    return password.length >= 6;
  };

  signupForm.addEventListener('submit', (event) => {
    event.preventDefault();

    const email = document.getElementById('email-input').value.trim();
    const password = passwordInput.value;
    const repeatPassword = repeatPasswordInput.value;

    if (!validatePasswordRequirements()) {
      alert('Password must be at least 6 characters long.');
      return;
    }

    if (password !== repeatPassword) {
      alert('Passwords do not match.');
      return;
    }

    if (localStorage.getItem(email)) {
      alert('This email is already registered. Please log in or use a different email.');
      return;
    }

    const accountData = { email, password };
    localStorage.setItem(email, JSON.stringify(accountData));

    alert('Registration successful! Redirecting to login.');
    window.location.href = 'login.html';
  });
}

const isLoginPage = window.location.pathname.includes('login.html');
const loginForm = document.getElementById('login-form');

if (loginForm && isLoginPage) {
  loginForm.addEventListener('submit', (event) => {
    event.preventDefault();
    
    const email = document.getElementById('email-input').value.trim();
    const password = document.getElementById('password-input').value;
    const accountData = JSON.parse(localStorage.getItem(email));

    if (accountData && accountData.password === password) {
      localStorage.setItem('loggedin', 'true');
      alert('Login successful! Welcome!');
      window.location.href = 'index.html';
    } else {
      alert('Invalid email or password. Please try again.');
    }
  });
}

/**
 * NAVBAR
 */
const navbar = document.querySelector("[data-navbar]");
const navTogglers = document.querySelectorAll("[data-nav-toggler]");
const overlay = document.querySelector("[data-overlay]");

const toggleNavbar = () => {
  if (navbar && overlay) {
    navbar.classList.toggle("active");
    overlay.classList.toggle("active");
    document.body.classList.toggle("nav-active");
  }
};

if (navTogglers.length) {
  navTogglers.forEach(toggler => toggler.addEventListener("click", toggleNavbar));
}

/**
 * HEADER & BACK TOP BUTTON
 */
const header = document.querySelector("[data-header]");
const backTopBtn = document.querySelector("[data-back-top-btn]");
let lastScrollPos = 0;

const hideHeader = () => {
  const isScrollBottom = lastScrollPos < window.scrollY;
  if (header) header.classList.toggle("hide", isScrollBottom);
  lastScrollPos = window.scrollY;
};

window.addEventListener("scroll", () => {
  if (window.scrollY >= 50) {
    header?.classList.add("active");
    backTopBtn?.classList.add("active");
    hideHeader();
  } else {
    header?.classList.remove("active");
    backTopBtn?.classList.remove("active");
  }
});

/**
 * HERO SLIDER
 */
const heroSlider = document.querySelector("[data-hero-slider]");
const heroSliderItems = document.querySelectorAll("[data-hero-slider-item]");
const heroSliderPrevBtn = document.querySelector("[data-prev-btn]");
const heroSliderNextBtn = document.querySelector("[data-next-btn]");

let currentSlidePos = 0;
let lastActiveSliderItem = heroSliderItems[0];

const updateSliderPos = () => {
  if (lastActiveSliderItem && heroSliderItems[currentSlidePos]) {
    lastActiveSliderItem.classList.remove("active");
    heroSliderItems[currentSlidePos].classList.add("active");
    lastActiveSliderItem = heroSliderItems[currentSlidePos];
  }
};

const slideNext = () => {
  currentSlidePos = (currentSlidePos >= heroSliderItems.length - 1) ? 0 : currentSlidePos + 1;
  updateSliderPos();
};

const slidePrev = () => {
  currentSlidePos = (currentSlidePos <= 0) ? heroSliderItems.length - 1 : currentSlidePos - 1;
  updateSliderPos();
};

if (heroSlider) {
  heroSliderNextBtn.addEventListener("click", slideNext);
  heroSliderPrevBtn.addEventListener("click", slidePrev);
}

/**
 * VIEW MORE MENU BUTTON
 */
document.addEventListener("DOMContentLoaded", () => {
  const viewMoreBtn = document.getElementById('view-more-btn');
  const additionalMenu = document.getElementById('additional-menu');

  if (viewMoreBtn && additionalMenu) {
    viewMoreBtn.addEventListener('click', (event) => {
      event.preventDefault();
      additionalMenu.classList.toggle('hidden');
      viewMoreBtn.querySelector('.text-1').textContent = additionalMenu.classList.contains('hidden') ? 'View All Menu' : 'Hide Menu';
      additionalMenu.scrollIntoView({ behavior: 'smooth' });
    });
  }
});

/**
 * CART FUNCTIONALITY
 */
document.addEventListener('DOMContentLoaded', () => {
  let cart = [];
  let totalBill = 0;

  const cartIcon = document.getElementById('cart-icon');
  const cartDropdown = document.getElementById('cart-dropdown');

  // Toggle cart dropdown visibility
  cartIcon.addEventListener('click', () => {
      if (cartDropdown.style.display === 'none' || cartDropdown.style.display === '') {
          cartDropdown.style.display = 'block'; // Show the dropdown
      } else {
          cartDropdown.style.display = 'none'; // Hide the dropdown
      }
  });

  // Add to Cart function
  function addToCart(name, price) {
      if (isNaN(price)) {
          alert("Invalid price for the item.");
          return;
      }

      cart.push({ name, price });
      totalBill += price;

      // Update cart count and notify the user
      document.getElementById('cart-count').textContent = cart.length;
      alert(`${name} has been added to your cart. Total: ${totalBill.toFixed(2)} Tk`);

      // Render updated cart
      renderCart();
  }

  // Render Cart Items and Total Bill
  function renderCart() {
      const cartList = document.getElementById('cart-list');
      const totalBillElement = document.getElementById('total-bill');
      cartList.innerHTML = ''; // Clear existing cart items

      cart.forEach((item, index) => {
          const li = document.createElement('li');
          li.classList.add('cart-item');
          li.innerHTML = `
              ${item.name} - ${item.price.toFixed(2)} Tk 
              <button class="remove-btn" data-index="${index}">Remove</button>
          `;
          cartList.appendChild(li);
      });

      totalBillElement.textContent = `Total: ${totalBill.toFixed(2)} Tk`;

      // Attach remove button functionality
      document.querySelectorAll('.remove-btn').forEach(button => {
          button.addEventListener('click', () => {
              removeFromCart(parseInt(button.dataset.index));
          });
      });
  }

  // Remove from Cart
  function removeFromCart(index) {
      if (index >= 0 && index < cart.length) {
          totalBill -= cart[index].price;
          cart.splice(index, 1);

          // Update cart count and render changes
          document.getElementById('cart-count').textContent = cart.length;
          renderCart();
      }
  }

  // Checkout function
  function checkout() {
      if (cart.length === 0) {
          alert('Your cart is empty. Add some items to proceed with the checkout.');
          return; // Prevent checkout if the cart is empty
      }

      alert(`Total bill is ${totalBill.toFixed(2)} Tk. Proceeding to checkout...`);

      // Clear cart after checkout
      cart = [];
      totalBill = 0;
      document.getElementById('cart-count').textContent = '0';
      renderCart();
  }

  // Attach "Add to Cart" functionality to buttons
  document.querySelectorAll('.add-to-cart-btn').forEach(button => {
      button.addEventListener('click', () => {
          const name = button.parentElement.querySelector('.card-title').textContent.trim();
          const priceText = button.parentElement.querySelector('.title-2').textContent.trim();
          const price = parseFloat(priceText);

          addToCart(name, price);
      });
  });

  // Attach "Checkout" functionality
  const checkoutButton = document.getElementById('checkout-btn');
  if (checkoutButton) {
      checkoutButton.addEventListener('click', () => {
          checkout();
      });
  }
});

