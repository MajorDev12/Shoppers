

// Usage
document.addEventListener("DOMContentLoaded", function () {
    initCartRedirect(".cart-cont", "cart.php");
    initProductSlider('.product-track', '.slider-btn.next', '.slider-btn.prev');
    initCountyAreaSelector("county", "area", "./includes/countries.json");
    updateDeliveryTime();
    checkUrlForMessage();

    document.querySelectorAll('.product-card').forEach(function (card) {
        card.addEventListener('click', function () {
            const productSlug = card.querySelector('.product-slug')?.value;
            const categorySlug = card.querySelector('.category-slug')?.value;
            const subCategorySlug = card.querySelector('.subcategory-slug')?.value;
            if (productSlug && categorySlug && subCategorySlug) {
                const url = `viewProduct.php?category=${encodeURIComponent(categorySlug)}&sub-category=${encodeURIComponent(subCategorySlug)}&product=${encodeURIComponent(productSlug)}`;
                window.location.href = url;
            }
        });
    });

});


function initCartRedirect(cartSelector, targetUrl) {
    const cart = document.querySelector(cartSelector);

    if (!cart) {
        return;
    }

    cart.addEventListener("click", function () {
        window.location.href = targetUrl;
    });
}




function toggleHamburgerMenu() {
    const sidebar = document.querySelector('#sidebar');

    if (!sidebar) {
        return;
    }

    sidebar.classList.toggle('active');
}

function closeHamburgerMenu() {
    const sidebar = document.querySelector('#sidebar');
    const closeSidebar = document.querySelector('.closeSidebar');
    if (!sidebar || !closeSidebar) return;

    closeSidebar.addEventListener('click', () => {
        sidebar.classList.remove('active');
    });
}




function initProductSlider(trackSelector, nextBtnSelector, prevBtnSelector, cardWidth = 240) {
  const track = document.querySelector(trackSelector);
  const next = document.querySelector(nextBtnSelector);
  const prev = document.querySelector(prevBtnSelector);

  if (!track || !next || !prev) return;

  // 👇 Function to determine visible cards based on screen width
  function getVisibleCards() {
    const screenWidth = window.innerWidth;
    if (screenWidth >= 1200) return 4; // Laptop
    if (screenWidth >= 992) return 3;  // Desktop
    if (screenWidth >= 768) return 2;  // Tablet
    return 1;                          // Phone
  }

  let visibleCards = getVisibleCards();

  // Update visibleCards on resize
  window.addEventListener("resize", () => {
    visibleCards = getVisibleCards();
  });

  // 👉 Scroll with arrows instead of transform
  next.addEventListener("click", () => {
    track.scrollBy({
      left: cardWidth,
      behavior: "smooth"
    });
  });

  prev.addEventListener("click", () => {
    track.scrollBy({
      left: -cardWidth,
      behavior: "smooth"
    });
  });

  // 👉 Make track scrollable with CSS
  track.style.overflowX = "auto";
  track.style.scrollBehavior = "smooth"; // smooth scrolling on drag/scroll
  track.style.display = "flex"; // keep items in a row
  track.style.scrollSnapType = "x mandatory"; // optional: snap to cards
}





function changeImage(thumbnail) {
  const mainImage = document.getElementById('mainImage');
  mainImage.src = thumbnail.src;

  // Remove active from all thumbnails
  document.querySelectorAll('.thumb').forEach(img => img.classList.remove('active'));

  // Add active class to clicked thumbnail
  thumbnail.classList.add('active');
}



function initCountyAreaSelector(countySelectId, areaSelectId, jsonPath) {
    const countySelect = document.getElementById(countySelectId);
    const areaSelect = document.getElementById(areaSelectId);

    if (!countySelect || !areaSelect) {
        return;
    }
    
    let areasByCounty = {};

    fetch(jsonPath)
        .then(response => response.json())
        .then(data => {
            areasByCounty = data;

            // Populate counties dropdown
            countySelect.innerHTML = "<option value=''>-- Select County --</option>";
            Object.keys(areasByCounty).forEach(county => {
                const option = document.createElement("option");
                option.value = county;
                option.textContent = county;
                countySelect.appendChild(option);
            });
        })
        .catch(error => console.error("Error loading counties.json:", error));

    // Populate area dropdown when county changes
    countySelect.addEventListener("change", function () {
        const selectedCounty = this.value;
        areaSelect.innerHTML = "<option value=''>-- Select Area --</option>";

        if (selectedCounty && areasByCounty[selectedCounty]) {
            areasByCounty[selectedCounty].forEach(area => {
                const option = document.createElement("option");
                option.value = area;
                option.textContent = area;
                areaSelect.appendChild(option);
            });
        }
    });
}



function showModal(event){
  event.preventDefault();
  const modals = document.querySelectorAll(".modal");

  if(!modals) return;

  modals.forEach( modal => {
    modal.style.display = "flex";
  })
}



function closeModal() {
//   const modal = document.getElementById("locationModal");
  const modals = document.querySelectorAll(".modal");

  if(!modals) return;

  modals.forEach( modal => {
    modal.style.display = "none";
  })

}



window.onclick = function(event) {
    const modal = document.getElementById("locationModal");
    const dropdownCont = document.querySelector('.userDropdown');
    if (event.target == modal) {
        modal.style.display = "none";
    }
    if (event.target == dropdownCont) {
        dropdownCont.classList.remove('active');
    }
};



function choosePickupLocation(event) {
    event.preventDefault();
    const countySelect = document.getElementById("county");
    const areaSelect = document.getElementById("area");
    
    const selectedCounty = countySelect.value;
    const selectedArea = areaSelect.value;

    if (selectedCounty && selectedArea) {
        // Redirect to checkout with selected location
        window.location.href = `checkout.php?pickup_location=${encodeURIComponent(selectedCounty + ', ' + selectedArea)}`;
    } else {
      displayErrorMessage("errorMessage", "Please select both a county and an area.");
    }
}



function processCheckout(event) {
    event.preventDefault();

    var checkoutForm = document.querySelector("#checkoutForm");
    if (!checkoutForm) return;
    var deliveryMethod = document.querySelector(".radioBtn:checked")?.value;
    var totalAmount = document.querySelector("#totalAmount").value.trim();
    var pickupLocation = document.querySelector("#pickupElement"); // Assuming this is your select element for pickup
    var phoneNumber = document.querySelector("#phoneNumber").value.trim(); // Assuming this is your input element for phone number
    

    if (!deliveryMethod) {
        displayErrorMessage("checkoutErrorMessage", "Please select a delivery method.");
        return;
    }

    if (deliveryMethod === "pickup") {
        if (pickupLocation.classList.contains("not-selected")) {
            displayErrorMessage("checkoutErrorMessage", "Please select a pickup location.");
            return;
        }
    } 

    checkoutForm.submit();

}



function displayErrorMessage(errorClass, message) {
    const errorMessage = document.querySelector(`.${errorClass}`);
    if (errorMessage) {
        errorMessage.textContent = message;
        errorMessage.style.display = "block";

        // Hide after 3 seconds
        setTimeout(() => {
            errorMessage.style.display = "none";
            errorMessage.textContent = "";
        }, 3000);
    }
}



function updateDeliveryTime() {
    const pickupDeliveryTimeEl = document.querySelector(".pickupDeliveryTime");
    const doorDeliveryTimeEl = document.querySelector(".doorDeliveryTime");

    if (!pickupDeliveryTimeEl || !doorDeliveryTimeEl) return;

    // Helper to format date as "DD Month"
    function formatDate(date) {
        const options = { day: '2-digit', month: 'long' };
        return date.toLocaleDateString('en-GB', options);
    }

    const today = new Date();

    // === PICKUP ===
    if (pickupDeliveryTimeEl) {
        const fromDatePickup = new Date(today);
        fromDatePickup.setDate(today.getDate() + 3);

        const toDatePickup = new Date(today);
        const pickupExtraDays = Math.random() > 0.5 ? 6 : 7;
        toDatePickup.setDate(today.getDate() + pickupExtraDays);

        pickupDeliveryTimeEl.innerHTML = `
            Delivery between <span>${formatDate(fromDatePickup)}</span> and <span>${formatDate(toDatePickup)}</span>
        `;
    }

    // === DOOR DELIVERY ===
    if (doorDeliveryTimeEl) {
        const fromDateDoor = new Date(today);
        fromDateDoor.setDate(today.getDate() + 5);

        const toDateDoor = new Date(today);
        const doorExtraDays = Math.random() > 0.5 ? 8 : 9;
        toDateDoor.setDate(today.getDate() + doorExtraDays);

        doorDeliveryTimeEl.innerHTML = `
            Delivery between <span>${formatDate(fromDateDoor)}</span> and <span>${formatDate(toDateDoor)}</span>
        `;
    }
}



function initRegistrationValidation(event) {
    event.preventDefault();
    const form = document.querySelector(".registerForm");
    if (!form) return; // Exit if the form isn't on this page

    const firstName = document.getElementById("first_name").value.trim();
    const lastName = document.getElementById("last_name").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const address = document.getElementById("address").value.trim();
    const password = document.getElementById("password").value;

    let error = "";

    // Validation rules
    if (!firstName || !lastName || !email || !phone || !address || !password) {
        error = "Please fill in all fields.";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        error = "Please enter a valid email address.";
    } else if (!/^\d{10,10}$/.test(phone)) {
        error = "Please enter a valid phone number (10 digits).";
    } else if (password.length < 6) {
        error = "Password must be at least 6 characters long.";
    }

    // Show error if any
    if (error) {
        displayErrorMessage("registerFormError", error);
        return;
    }else{
        form.submit();
    }
}



function initLoginValidation(event) {
    event.preventDefault();
    const form = document.querySelector(".loginForm");
    if (!form) return;

    const emailOrPhone = document.getElementById("emailorPhone").value.trim();
    const password = document.getElementById("password").value.trim();
    const loginType = document.getElementById("loginType");  // Hidden input element (no .value.trim() here)
    let error = "";

    // Check if fields are filled
    if (!emailOrPhone || !password) {
        error = "Please fill in all fields.";
    } 
    // Check if numeric → validate as phone
    else if (/^\d+$/.test(emailOrPhone)) {
        if (!/^\d{10}$/.test(emailOrPhone)) {
            error = "Please enter a valid phone number (10 digits).";
        } else {
            loginType.value = "phone";  // Correct way to set value
        }
    } 
    // Else validate as email
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailOrPhone)) {
        error = "Please enter a valid email address.";
    } else {
        loginType.value = "email";  // Correct way to set value
    }

    // Password length check
    if (!error && password.length < 6) {
        error = "Password must be at least 6 characters long.";
    }

    // If there is an error, display it
    if (error) {
        displayErrorMessage("loginFormError", error);
        return;
    } else {
        // Proceed with form submission
        form.submit();  // Uncomment this to submit the form after validation
    }
}



function toggleUserDropdown() {
    const dropdownCont = document.querySelector('.userDropdown');
    if (!dropdownCont) return;
    dropdownCont.classList.toggle('active');
}



function closeMessageModal() {
    const messageModal = document.querySelector('.messageModal');
    if(!messageModal) return;

    messageModal.classList.remove('active');
}



function showMessageModal(message) {
    const messageModal = document.querySelector('.messageModal');
    if (!messageModal) return;

    messageModal.querySelector('.messageText').textContent = message;
    messageModal.classList.add('active');

    setTimeout(() => {
        closeMessageModal();
    }, 3000);

}



function checkUrlForMessage() {
    // If the message has already been shown in this session, do nothing
    if (sessionStorage.getItem('messageShown')) return;

    // Get the message parameter from the URL
    const urlParams = new URLSearchParams(window.location.search);
    const message = urlParams.get('message');

    // If a message is found, show the message modal
    if (message) {
        showMessageModal(message);
        // Mark the message as shown in sessionStorage
        sessionStorage.setItem('messageShown', 'true');
    }
}



function addCategory(event){
    event.preventDefault();
    const name = document.querySelector("#categoryName").value.trim();
    const form = document.querySelector("#categoryForm");

    if(!name) {
        displayErrorMessage("categoryErrorMessage", "name cannot be empty");
        return;
    };

    form.submit();

}



function addSubCategory(event){
    event.preventDefault();
    const name = document.querySelector("#subCategoryName").value.trim();
    const category = document.querySelector("#categoryId").value.trim();
    const form = document.querySelector("#subCategoryForm");

    if(!category) {
        displayErrorMessage("subCategoryErrorMessage", "Please Choose Category");
        return;
    };


    if(!name) {
        displayErrorMessage("subCategoryErrorMessage", "name cannot be empty");
        return;
    };

    form.submit();

}