function add_products_form_details() {

    let offer_photos_li = document.querySelectorAll(".offer-photos-li");
    let current_offer_product_li = document.querySelectorAll(".current-offer-product-li");
    let mobile_phones_li = document.querySelectorAll(".mobile-phones-li");
    let mobile_chrage_li = document.querySelectorAll(".mobile-chrage-li");
    let back_covers_li = document.querySelectorAll(".back-covers-li");
    let earbds_li = document.querySelectorAll(".earbds-li");
    let powerbank_li = document.querySelectorAll(".powerbank-li");
  
    let offer_front_photo_form = document.querySelector(".offer-front-photo-form");
    let current_offer_product_form = document.querySelector(".current-offer-product-form");
    let mobile_product_form = document.querySelector(".mobile-product-form");
    let mobile_chrager_product_form = document.querySelector(".mobile-chrager-product-form");
    let backcovers_form = document.querySelector(".backcovers-form");
    let earbuds_product_form = document.querySelector(".earbuds-product-form");
    let powerbank_product_form = document.querySelector(".powerbank-product-form");
  
    let admin_offer_product_div = document.querySelector(".admin-offer-product-div");
    let admin_mobile_phone_div = document.querySelector(".admin-mobile-phone-div");
    let admin_mobile_charger_div = document.querySelector(".admin-mobile-charger-div");
    let admin_mobile_covers_div = document.querySelector(".admin-mobile-covers-div");
    let admin_earbuds_div = document.querySelector(".admin-earbuds-div");
    let admin_powerbank_div = document.querySelector(".admin-powerbank-div");
  
    let customer_view_option = document.querySelector(".customer-view-option");
    let additional_view_details = document.querySelector(".additional-view-details");
    let close_view_details = document.querySelector(".close-view-details");
    let admin_select_inner_box = document.querySelector(".admin-select-inner-box");
  
    let customer_feedback_li = document.querySelector(".customer-feedback-li");
    let customer_enquery_li = document.querySelector(".customer-enquery-li");
    let customer_feedback_point = document.querySelector(".customer-feedback-point");
    let customer_enquery_point = document.querySelector(".customer-enquery-point");

    customer_feedback_li.addEventListener('click', function () {
      customer_feedback_point.style.display = "block";
      customer_enquery_point.style.display = "none";
    })
    customer_enquery_li.addEventListener('click', function () {
      customer_feedback_point.style.display = "none";
      customer_enquery_point.style.display = "block";
    })

    additional_view_details.addEventListener('click', function () {
      customer_view_option.style.display = "block";
      admin_select_inner_box.style.display = "none";
  
      offer_front_photo_form.style.display = "none";
      current_offer_product_form.style.display = "none";
      mobile_product_form.style.display = "none";
      mobile_chrager_product_form.style.display = "none";
      backcovers_form.style.display = "none";
      earbuds_product_form.style.display = "none";
      powerbank_product_form.style.display = "none";
  
      admin_offer_product_div.style.display = "none";
      admin_mobile_phone_div.style.display = "none";
      admin_mobile_charger_div.style.display = "none";
      admin_mobile_covers_div.style.display = "none";
      admin_earbuds_div.style.display = "none";
      admin_powerbank_div.style.display = "none";
    })
  
    close_view_details.addEventListener('click', function () {
      customer_view_option.style.display = "none";
      admin_select_inner_box.style.display = "block";
      customer_feedback_point.style.display = "none";
      customer_enquery_point.style.display = "none";
    })
  
  
    offer_photos_li.forEach((offer_photo_li_select) => {
      offer_photo_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "block";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "none";

        admin_offer_product_div.style.display = "none";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";

        offer_front_photo_form.style.display = "flex";
        offer_front_photo_form.style.justifyContent = "center";
        offer_front_photo_form.style.alignItmes = "center";
      })
    })
  
    current_offer_product_li.forEach((current_offer_product_li_select) => {
      current_offer_product_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "block";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "none";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";
  
        admin_offer_product_div.style.display = "block";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
  
        current_offer_product_form.style.display = "flex";
        current_offer_product_form.style.justifyContent = "center";
        current_offer_product_form.style.alignItmes = "center";
      })
    })
  
    mobile_phones_li.forEach((mobile_phones_li_select) => {
      mobile_phones_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "block";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "none";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";
  
        admin_mobile_phone_div.style.display = "block";
        admin_offer_product_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
  
        mobile_product_form.style.display = "flex";
        mobile_product_form.style.justifyContent = "center";
        mobile_product_form.style.alignItmes = "center";
      })
    })
  
    mobile_chrage_li.forEach((mobile_chrage_li_select) => {
      mobile_chrage_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "block";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "none";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";
  
        admin_mobile_charger_div.style.display = "block";
        admin_offer_product_div.style.display = "none";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
  
        mobile_chrager_product_form.style.display = "flex";
        mobile_chrager_product_form.style.justifyContent = "center";
        mobile_chrager_product_form.style.alignItmes = "center";
      })
    })
  
    back_covers_li.forEach((back_covers_li_select) => {
      back_covers_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "block";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "none";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";
  
        admin_mobile_covers_div.style.display = "block";
        admin_offer_product_div.style.display = "none";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
  
        backcovers_form.style.display = "flex";
        backcovers_form.style.justifyContent = "center";
        backcovers_form.style.alignItmes = "center";
      })
    })
  
    earbds_li.forEach((earbds_li_select) => {
      earbds_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "block";
        powerbank_product_form.style.display = "none";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";
  
        admin_earbuds_div.style.display = "block";
        admin_offer_product_div.style.display = "none";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
  
        earbuds_product_form.style.display = "flex";
        earbuds_product_form.style.justifyContent = "center";
        earbuds_product_form.style.alignItmes = "center";
      })
    })
  
    powerbank_li.forEach((powerbank_li_select) => {
      powerbank_li_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "block";
  
        customer_view_option.style.display = "none";
        admin_select_inner_box.style.display = "block";
        customer_feedback_point.style.display = "none";
        customer_enquery_point.style.display = "none";
  
        admin_powerbank_div.style.display = "block";
        admin_offer_product_div.style.display = "none";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
  
        powerbank_product_form.style.display = "flex";
        powerbank_product_form.style.justifyContent = "center";
        powerbank_product_form.style.alignItmes = "center";
      })
    })
  
    let close_icon_form = document.querySelectorAll(".close-icon-form");
    close_icon_form.forEach((close_icon_form_select) => {
      close_icon_form_select.addEventListener('click', function () {
        offer_front_photo_form.style.display = "none";
        current_offer_product_form.style.display = "none";
        mobile_product_form.style.display = "none";
        mobile_chrager_product_form.style.display = "none";
        backcovers_form.style.display = "none";
        earbuds_product_form.style.display = "none";
        powerbank_product_form.style.display = "none";
  
        admin_offer_product_div.style.display = "none";
        admin_mobile_phone_div.style.display = "none";
        admin_mobile_charger_div.style.display = "none";
        admin_mobile_covers_div.style.display = "none";
        admin_earbuds_div.style.display = "none";
        admin_powerbank_div.style.display = "none";
      })
    })
  }
