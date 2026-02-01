const swiper = new Swiper('.card-wrapper', {
  loop: true,
  slidesPerView: 3,
  spaceBetween: 10,
  centeredSlides: true,

  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },

  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
});

function removeArrowsOnMobile() {
  if (window.innerWidth <= 600) {
    const swiperNext = document.querySelector('.swiper-button-next');
    const swiperPrev = document.querySelector('.swiper-button-prev');

    if (swiperNext) swiperNext.remove();
    if (swiperPrev) swiperPrev.remove();
  }
}

const swiperNext = document.querySelector('.swiper-button-next');
const swiperPrev = document.querySelector('.swiper-button-prev');

if (swiperNext) swiperNext.remove();
if (swiperPrev) swiperPrev.remove();



function login() {
  let sign_in_details = document.getElementsByClassName("sign-in-details")[0];
  let sign_in_account_details = document.getElementsByClassName("sign-in-account-details")[0];
  let forget_password_form = document.getElementsByClassName("forget-password-form")[0];
  let sign_in_link = document.getElementById("sign-in-link");
  let login_link = document.querySelectorAll("#login-link");
  let forget_link = document.getElementById("forget-link");

  sign_in_link.addEventListener('click', function () {
    sign_in_account_details.style.display = "block";
    sign_in_details.style.display = "none";
  });

  login_link.forEach(function (backButton) {
    backButton.addEventListener('click', function () {
      sign_in_account_details.style.display = "none";
      forget_password_form.style.display = "none";
      sign_in_details.style.display = "block";
    })
  })

  forget_link.addEventListener('click', function () {
    forget_password_form.style.display = "block";
    sign_in_account_details.style.display = "none";
    sign_in_details.style.display = "none";
  });
}

function fliter_display() {
  let fliter_icon_i = document.querySelector(".fliter-icon-i");
  let filter_option = document.querySelector(".filter-option");
  fliter_icon_i.addEventListener('click', function () {
    filter_option.style.display = "block";
  })

  let close_icon_i = document.querySelector(".close-icon-i");
  close_icon_i.addEventListener('click', function () {
    filter_option.style.display = "none";
  })
}

function fliter_option_mobiles() {
  document.addEventListener('DOMContentLoaded', function() {
    let filterDetails = document.querySelector(".filter-details");
    let productBrands = document.querySelectorAll(".products-brand");

    filterDetails.addEventListener('click', (event) => {
      if (event.target.tagName === 'LI') { 
        let selectedBrand = event.target.getAttribute('data-brand');

        productBrands.forEach((productBrand) => {
          let productBrandName = productBrand.textContent.trim(); 

            if (productBrandName === selectedBrand) {
                productBrand.closest('.product-content').style.display = "block";  
            } else {
                productBrand.closest('.product-content').style.display = "none";  
            }
        });
      }
    });
});

}


function filter_option_mobile_chargers() {
  document.addEventListener('DOMContentLoaded', function() {
    let filterDetails = document.querySelector(".filter-details");
    let productBrands = document.querySelectorAll(".products-type");

    filterDetails.addEventListener('click', (event) => {
        if (event.target.tagName === 'LI') { 
        let selectedBrand = event.target.getAttribute('data-brand');

        productBrands.forEach((productBrand) => {
            let productBrandName = productBrand.textContent.trim(); 

            if (productBrandName === selectedBrand) {
                productBrand.closest('.product-content').style.display = "block";  
            } else {
                productBrand.closest('.product-content').style.display = "none";  
            }
        });
        }
    });
    });
}

function search_engine_option() {
  let product_content = document.querySelectorAll(".product-content");
  let search = document.querySelector(".search-option");

  let notFountNotification = document.createElement("p");
  notFountNotification.textContent = "Product Not Found...";
  notFountNotification.style.display = "none";
  document.querySelector(".products-box").appendChild(notFountNotification);

  search.addEventListener('keyup', function (event) {
    let enteredValue = event.target.value.toUpperCase();
    let product_count = 0;

    for (i = 0; i < product_content.length; i++) {
      product_name = product_content[i].querySelector(".products-name b").textContent;

      if (product_name.toUpperCase().indexOf(enteredValue) < 0) {
        product_content[i].style.display = "none";
      } else {
        product_content[i].style.display = "block";
        product_count = product_count + 1;
      }
    }
    if (product_count === 0) {
      notFountNotification.style.display = "block";
    } else {
      notFountNotification.style.display = "none";
    }
  })
}

function search_engine_option_mobileCharges() {
  let product_content = document.querySelectorAll(".product-content");
  let search = document.querySelector(".search-option");

  let notFountNotification = document.createElement("p");
  notFountNotification.textContent = "Product Not Found...";
  notFountNotification.style.display = "none";
  document.querySelector(".products-box").appendChild(notFountNotification);

  search.addEventListener('keyup', function (event) {
    let enteredValue = event.target.value.toUpperCase();
    let product_count = 0;

    for (i = 0; i < product_content.length; i++) {
      product_name = product_content[i].querySelector(".products-version b").textContent;

      if (product_name.toUpperCase().indexOf(enteredValue) < 0) {
        product_content[i].style.display = "none";
      } else {
        product_content[i].style.display = "block";
        product_count = product_count + 1;
      }
    }
    if (product_count === 0) {
      notFountNotification.style.display = "block";
    } else {
      notFountNotification.style.display = "none";
    }
  })
}

function fliter_option_home() {
  let product_content = document.querySelectorAll(".pro-off");
  let search = document.querySelector(".search-option");
  let main_back_photo = document.querySelector(".main-back-photo");
  let container_body = document.querySelector(".container-body");

  let notFountNotification = document.createElement("p");
  notFountNotification.textContent = "Product Not Found...";
  notFountNotification.style.display = "none";
  document.querySelector(".products-offer").appendChild(notFountNotification);

  search.addEventListener('keyup', function (event) {
    let enteredValue = event.target.value.toUpperCase();
    let product_count = 0;

    for (i = 0; i < product_content.length; i++) {
      product_name = product_content[i].querySelector(".offer-name p").textContent;

      if (product_name.toUpperCase().indexOf(enteredValue) < 0) {
        product_content[i].style.display = "none";
      } else {
        product_content[i].style.display = "block";
        product_count = product_count + 1;
      }
    }

    if (product_count === 0) {
      notFountNotification.style.display = "block";
    } else {
      notFountNotification.style.display = "none";
    }

    if (enteredValue != 0) {
      main_back_photo.style.display = "none";
      container_body.style.display = "none";
    } else {
      main_back_photo.style.display = "block";
      container_body.style.display = "block";

      container_body.style.display = "flex"
      container_body.style.justifyContent = "center";
      container_body.style.alignItmes = "center";

      main_back_photo.style.display = "flex"
      main_back_photo.style.justifyContent = "center";
      main_back_photo.style.alignItmes = "center";
    }
  })
}

function product_img_change() {
  let product_main_photo = document.querySelector(".product-main-photo");
  let photo = product_main_photo.querySelector("img").getAttribute("src");
  let img_div = document.querySelectorAll(".img-div");

  img_div.forEach((img_div_button) => {
    let img_photo = img_div_button.querySelector("img").getAttribute("src");
    img_div_button.addEventListener('click', function () {
      product_main_photo.querySelector("img").setAttribute("src", img_photo);
    })
  })

  let img_divs = document.querySelectorAll(".img-div");

    img_divs.forEach((img_div) => {
        let img = img_div.querySelector("img");

        if (!img.getAttribute('src') || img.getAttribute('src').trim() === "") {
            img_div.style.display = "none"; 
        } else {
            img_div.style.display = "block"; 
        }
    });
}

function additional_photos_form() {
  let additional_photos = document.querySelectorAll(".additional-photos");

  additional_photos.forEach(function(additional_photo) {
    let alladditional_photos = additional_photo.querySelectorAll("p"); 
    let photos_additional = additional_photo.querySelector(".photos-additional"); 

    alladditional_photos.forEach(function(additional_img) {
      additional_img.addEventListener('click', function() {
        if (photos_additional.style.display === "none" || photos_additional.style.display === "") {
          photos_additional.style.display = "block";
        } else {
          photos_additional.style.display = "none";
        }
      });
    });
  });
}

function offer_rate_functions(){
  let pro_off = document.querySelectorAll(".pro-off");
  pro_off.forEach((pro_off_btn) => {
      pro_off_btn.addEventListener('click', function () {
          let form_submit = pro_off_btn.querySelector("form");
          let submit_button = form_submit.querySelector("input[type='submit']");
          submit_button.click();
      });
  });



  let pro_off_div = document.querySelectorAll(".pro-off");
  pro_off_div.forEach((proOffDiv) =>{
      let product_price = parseFloat(proOffDiv.querySelector(".product-price").textContent);
      let product_offer_price = parseFloat(proOffDiv.querySelector(".product-offer-price").textContent);
      let calculate_rate = ((product_price - product_offer_price) / product_price) * 100;
      let product_offer_percentage = proOffDiv.querySelector(".product-offer-percentage");
      if (calculate_rate % 1 === 0) {
          product_offer_percentage.textContent = calculate_rate + "%";
      } else {
          product_offer_percentage.textContent = calculate_rate.toFixed(2) + "%";
      }
  })
}

function product_totalprice_count(){
  let totalPrice = 0;
  function handleCheckboxClick(event){
      let checkbox = event.target;
      let productPrice = parseFloat(checkbox.getAttribute('data-price'));
      
      if (checkbox.checked){
          totalPrice += productPrice * parseInt(checkbox.closest('.add-to-cart-items').querySelector('.quantity').value);
      } else {
          totalPrice -= productPrice * parseInt(checkbox.closest('.add-to-cart-items').querySelector('.quantity').value);
      }
      document.getElementById('total-price').innerText = totalPrice.toFixed(2);
  }

  document.addEventListener('DOMContentLoaded', function() {
      let checkboxes = document.querySelectorAll('.product-checkbox');
      checkboxes.forEach(function(checkbox) {
          checkbox.addEventListener('change', handleCheckboxClick);
      });
  });

  let quantityInputs = document.querySelectorAll('.quantity');
  quantityInputs.forEach((input) => {
  input.addEventListener('input', function() {
    let price = parseFloat(input.getAttribute('data-price'));

    let quantity = input.value;
    if (quantity < 1 || isNaN(quantity)) {
        quantity = 1;
        input.value = 1;
    }
    let priceDisplay = input.nextElementSibling;
    priceDisplay.textContent = (price * quantity).toFixed(2);

    let checkbox = input.closest('.add-to-cart-items').querySelector('.product-checkbox');
    if (checkbox.checked) {
        totalPrice += (price * quantity) - (price * parseFloat(input.getAttribute('data-prev-quantity') || 1));
        document.getElementById('total-price').innerText = totalPrice.toFixed(2);
    }

    input.setAttribute('data-prev-quantity', quantity);
    });
  });
}