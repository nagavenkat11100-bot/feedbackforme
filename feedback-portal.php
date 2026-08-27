<?php
/*
===========================================================
 PRODUCT FEEDBACK PORTAL - SINGLE PHP FILE
 ----------------------------------------------------------
 1. Customer clicks Feedback Form
 2. Short attractive opening animation
 3. Select product + customer details
 4. Product feedback page
 5. Delivery feedback page
 6. Thank-you page
 7. All feedback is saved automatically to:
       feedback_records.csv
    The CSV file opens directly in Microsoft Excel.
 8. English / Telugu language switch
===========================================================
*/

$csvFile = __DIR__ . DIRECTORY_SEPARATOR . "feedback_records.csv";
$submitted = false;
$successName = "";
$submittedDateTime = "";
$errors = [];

function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_feedback"])) {

    $name            = trim($_POST["name"] ?? "");
    $phone           = trim($_POST["phone"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $product         = trim($_POST["product"] ?? "");
    $category        = trim($_POST["category"] ?? "");
    $purchaseDate    = trim($_POST["purchase_date"] ?? "");

    /* Product feedback */
    $productQuality  = trim($_POST["product_quality"] ?? "");
    $priceFair       = trim($_POST["price_fair"] ?? "");
    $packaging       = trim($_POST["packaging"] ?? "");
    $productRating   = trim($_POST["product_rating"] ?? "");
    $productFeedback = trim($_POST["product_feedback"] ?? "");

    /* Delivery feedback */
    $deliveredOnTime = trim($_POST["delivered_on_time"] ?? "");
    $deliveryCharges = trim($_POST["delivery_charges"] ?? "");
    $extraCharge     = trim($_POST["extra_charge"] ?? "");
    $deliveryPerson  = trim($_POST["delivery_person"] ?? "");
    $deliveryRating  = trim($_POST["delivery_rating"] ?? "");
    $deliveryFeedback = trim($_POST["delivery_feedback"] ?? "");

    if ($name === "") $errors[] = "Please enter your full name.";
    if ($phone === "") $errors[] = "Please enter your phone number.";
    if ($email === "") $errors[] = "Please enter your email address.";
    if ($product === "") $errors[] = "Please select a product.";

    if ($productQuality === "") $errors[] = "Please rate the product quality.";
    if ($priceFair === "") $errors[] = "Please tell us whether the price was fair.";
    if ($productRating === "") $errors[] = "Please give a product rating.";
    if ($productFeedback === "") $errors[] = "Please enter your product feedback.";

    if ($deliveredOnTime === "") $errors[] = "Please tell us whether the product was delivered on time.";
    if ($deliveryCharges === "") $errors[] = "Please tell us whether the delivery charges were okay.";
    if ($extraCharge === "") $errors[] = "Please tell us whether any extra delivery charge was taken.";
    if ($deliveryPerson === "") $errors[] = "Please rate the delivery person's service.";
    if ($deliveryRating === "") $errors[] = "Please give a delivery rating.";
    if ($deliveryFeedback === "") $errors[] = "Please enter your delivery feedback.";

    if (empty($errors)) {

        $submittedDateTime = date("Y-m-d H:i:s");

        $headers = [
            "Date & Time",
            "Customer Name",
            "Phone Number",
            "Email Address",
            "Product",
            "Category",
            "Purchase Date",

            "Product Quality",
            "Price Fairness",
            "Packaging",
            "Product Rating",
            "Product Feedback",

            "Delivered On Time",
            "Delivery Charges",
            "Extra Delivery Charge",
            "Delivery Person Service",
            "Delivery Rating",
            "Delivery Feedback"
        ];

        $row = [
            $submittedDateTime,
            $name,
            $phone,
            $email,
            $product,
            $category,
            $purchaseDate,

            $productQuality,
            $priceFair,
            $packaging,
            $productRating . " / 5",
            $productFeedback,

            $deliveredOnTime,
            $deliveryCharges,
            $extraCharge,
            $deliveryPerson,
            $deliveryRating . " / 5",
            $deliveryFeedback
        ];

        $newFile = !file_exists($csvFile) || filesize($csvFile) === 0;

        $fp = @fopen($csvFile, "a");

        if ($fp) {
            if ($newFile) {
                fputcsv($fp, $headers);
            }

            fputcsv($fp, $row);
            fclose($fp);

            $submitted = true;
            $successName = $name;
        } else {
            $errors[] = "Feedback could not be saved. Please give PHP permission to write in this folder.";
        }
    }
}

$products = [
    ["Wireless Headphones", "వైర్‌లెస్ హెడ్‌ఫోన్స్", "Electronics", "🎧"],
    ["Smart Watch", "స్మార్ట్ వాచ్", "Electronics", "⌚"],
    ["Bluetooth Speaker", "బ్లూటూత్ స్పీకర్", "Electronics", "🔊"],
    ["Men's T-Shirt", "పురుషుల టీ-షర్ట్", "Clothing", "👕"],
    ["Women's Dress", "మహిళల డ్రెస్", "Clothing", "👗"],
    ["Running Shoes", "రన్నింగ్ షూస్", "Footwear", "👟"],
    ["Programming Book", "ప్రోగ్రామింగ్ పుస్తకం", "Books", "📚"],
    ["Coffee Maker", "కాఫీ మేకర్", "Home Appliances", "☕"],
    ["Rice Bag 10 KG", "బియ్యం బ్యాగ్ 10 కేజీ", "Food", "🍚"],
    ["Kitchen Mixer", "కిచెన్ మిక్సర్", "Home Appliances", "🥣"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Product Feedback Portal</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Telugu:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    min-height:100vh;
    color:#fff;
    font-family:"Segoe UI","Noto Sans Telugu",Arial,sans-serif;

    /* CLEAR BACKGROUND IMAGE */
    background-image:url("feedback-bg.png");
    background-repeat:no-repeat;
    background-size:cover;
    background-position:center center;
    background-attachment:fixed;
}

/* Very light overlay only for text readability.
   The background image remains clearly visible. */
body::before{
    content:"";
    position:fixed;
    inset:0;
    background:rgba(3,7,18,.18);
    z-index:-1;
    pointer-events:none;
}

.page{
    width:94%;
    max-width:1250px;
    margin:0 auto;
    padding:22px 0 60px;
    position:relative;
    z-index:1;
}

.navbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    padding:15px 20px;
    margin-bottom:22px;

    background:rgba(5,10,25,.72);
    border:1px solid rgba(255,255,255,.25);
    backdrop-filter:blur(8px);
    -webkit-backdrop-filter:blur(8px);

    border-radius:18px;
    box-shadow:0 10px 35px rgba(0,0,0,.25);
}

.logo{
    font-size:22px;
    font-weight:800;
    letter-spacing:.6px;
}

.logo i{
    color:#00e5ff;
    margin-right:8px;
}

.nav-actions{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.nav-btn,
.feedback-open,
.language-btn{
    border:0;
    color:#fff;
    padding:11px 17px;
    border-radius:30px;
    cursor:pointer;
    font-weight:800;
    transition:.3s;
}

.nav-btn{
    background:rgba(255,255,255,.10);
}

.feedback-open{
    background:linear-gradient(135deg,#00bdf5,#7638ff);
    box-shadow:0 8px 25px rgba(0,190,245,.22);
}

.language-btn{
    background:linear-gradient(135deg,#ff9f1c,#ff3d81);
}

.nav-btn:hover,
.feedback-open:hover,
.language-btn:hover{
    transform:translateY(-2px);
}

.hero{
    min-height:430px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;

    padding:55px 25px;

    /* Transparent so background image is clearly visible */
    background:rgba(4,9,25,.30);
    border:1px solid rgba(255,255,255,.28);
    backdrop-filter:blur(2px);
    -webkit-backdrop-filter:blur(2px);

    border-radius:28px;
    box-shadow:0 20px 60px rgba(0,0,0,.22);
}

.hero-content{
    max-width:820px;
}

.hero-icon{
    width:95px;
    height:95px;
    margin:0 auto 20px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;
    font-size:42px;

    background:linear-gradient(135deg,#00c6ff,#7b2cff);
    box-shadow:0 15px 45px rgba(0,198,255,.30);

    animation:floatIcon 3s ease-in-out infinite;
}

@keyframes floatIcon{
    50%{
        transform:translateY(-8px);
    }
}

.hero h1{
    font-size:clamp(34px,5vw,60px);
    margin-bottom:13px;
    text-shadow:0 5px 20px rgba(0,0,0,.6);
}

.hero p{
    color:#fff;
    font-size:18px;
    line-height:1.65;
    text-shadow:0 2px 10px rgba(0,0,0,.75);
    margin-bottom:28px;
}

.big-feedback-btn{
    border:0;
    padding:16px 34px;
    border-radius:50px;

    color:#fff;
    background:linear-gradient(135deg,#00c6ff,#7b2cff);

    font-size:18px;
    font-weight:800;
    cursor:pointer;

    box-shadow:0 12px 35px rgba(0,180,255,.28);
    transition:.35s;
}

.big-feedback-btn:hover{
    transform:translateY(-4px) scale(1.02);
}

.steps{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:14px;
    margin:22px 0;
}

.step{
    padding:19px;
    text-align:center;

    background:rgba(5,10,25,.55);
    border:1px solid rgba(255,255,255,.20);
    backdrop-filter:blur(5px);

    border-radius:18px;
}

.step i{
    display:block;
    font-size:25px;
    color:#00e5ff;
    margin-bottom:9px;
}

.step strong{
    display:block;
    margin-bottom:5px;
}

.step span{
    color:#d5ddf1;
    font-size:13px;
}

#feedbackArea{
    display:none;
}

.form-card{
    margin-top:24px;
    padding:28px;

    background:rgba(4,9,24,.62);
    border:1px solid rgba(255,255,255,.25);
    backdrop-filter:blur(7px);
    -webkit-backdrop-filter:blur(7px);

    border-radius:25px;
    box-shadow:0 25px 70px rgba(0,0,0,.28);
}

.progress{
    display:flex;
    justify-content:center;
    gap:8px;
    margin-bottom:28px;
    flex-wrap:wrap;
}

.progress span{
    padding:8px 14px;
    border-radius:30px;

    color:#aebbd8;
    background:rgba(255,255,255,.08);

    font-size:13px;
    font-weight:700;
}

.progress span.active{
    color:#fff;
    background:linear-gradient(135deg,#00c6ff,#7b2cff);
}

.form-page{
    display:none;
    animation:pageIn .45s ease;
}

.form-page.active{
    display:block;
}

@keyframes pageIn{
    from{
        opacity:0;
        transform:translateX(18px);
    }
    to{
        opacity:1;
        transform:translateX(0);
    }
}

.section-title{
    font-size:30px;
    margin-bottom:7px;
}

.section-subtitle{
    color:#d1d9ed;
    line-height:1.55;
    margin-bottom:25px;
}

.products{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
}

.product-card{
    position:relative;
    padding:21px 14px;

    background:rgba(255,255,255,.08);
    border:1px solid rgba(255,255,255,.17);
    border-radius:18px;

    text-align:center;
    cursor:pointer;
    transition:.3s;
}

.product-card:hover{
    transform:translateY(-5px);
    border-color:#00e5ff;
}

.product-card.selected{
    background:rgba(0,210,255,.14);
    border:2px solid #00e5ff;
    box-shadow:0 0 25px rgba(0,210,255,.18);
}

.product-card input{
    position:absolute;
    opacity:0;
}

.product-check{
    display:none;

    position:absolute;
    top:9px;
    right:9px;

    width:26px;
    height:26px;

    border-radius:50%;
    align-items:center;
    justify-content:center;

    background:#00d49b;
}

.product-card.selected .product-check{
    display:flex;
}

.product-icon{
    font-size:45px;
    margin-bottom:10px;
}

.product-name{
    font-weight:800;
    font-size:16px;
}

.product-category{
    color:#b9c5df;
    font-size:12px;
    margin-top:6px;
}

/* NO PRODUCT PRICES ARE DISPLAYED */

.input-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.input-group{
    margin-bottom:19px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:700;
}

label i{
    color:#00d9ff;
    margin-right:7px;
}

input,
select,
textarea{
    width:100%;
    padding:13px 14px;

    color:#fff;
    background:rgba(0,0,0,.30);

    border:1px solid rgba(255,255,255,.22);
    border-radius:12px;

    outline:none;
    font-size:15px;
}

input:focus,
select:focus,
textarea:focus{
    border-color:#00d9ff;
    box-shadow:0 0 0 3px rgba(0,217,255,.08);
}

input::placeholder,
textarea::placeholder{
    color:#aab5ce;
}

select option{
    color:#111;
    background:#fff;
}

.selected-product{
    padding:13px 15px;
    border-radius:12px;
    background:rgba(0,217,255,.10);
    border:1px solid rgba(0,217,255,.25);
    color:#8deeff;
    font-weight:800;
}

.choice-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
}

.choice{
    position:relative;
}

.choice input{
    position:absolute;
    opacity:0;
}

.choice label{
    min-height:65px;
    margin:0;

    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;

    padding:12px;

    border:1px solid rgba(255,255,255,.15);
    border-radius:14px;

    background:rgba(255,255,255,.06);
    cursor:pointer;
    transition:.25s;
}

.choice input:checked + label{
    background:rgba(0,217,255,.14);
    border-color:#00e5ff;
    box-shadow:0 0 20px rgba(0,217,255,.10);
}

.stars{
    display:flex;
    flex-direction:row-reverse;
    justify-content:flex-end;
    gap:4px;
}

.stars input{
    display:none;
}

.stars label{
    font-size:43px;
    color:#566078;
    cursor:pointer;
    transition:.2s;
}

.stars input:checked ~ label,
.stars label:hover,
.stars label:hover ~ label{
    color:#ffd23f;
    transform:scale(1.1);
}

.rating-note{
    color:#b6c2db;
    font-size:13px;
    margin-top:5px;
}

.question{
    margin:22px 0 8px;
    font-size:18px;
}

.yesno{
    display:flex;
    gap:13px;
    flex-wrap:wrap;
}

.yesno input{
    display:none;
}

.yesno label{
    margin:0;
    min-width:130px;

    padding:13px 18px;
    text-align:center;

    border-radius:30px;
    border:1px solid rgba(255,255,255,.17);
    background:rgba(255,255,255,.07);

    cursor:pointer;
    transition:.25s;
}

.yesno input:checked + label{
    background:linear-gradient(135deg,#00c6ff,#7b2cff);
    border-color:transparent;
}

.nav-buttons{
    display:flex;
    justify-content:space-between;
    gap:12px;
    margin-top:27px;
    flex-wrap:wrap;
}

.action{
    border:0;
    padding:13px 24px;
    border-radius:35px;

    color:#fff;
    font-weight:800;
    cursor:pointer;

    transition:.3s;
}

.back{
    background:#2b334d;
}

.next{
    margin-left:auto;
    background:linear-gradient(135deg,#00c6ff,#7b2cff);
}

.submit{
    margin-left:auto;
    background:linear-gradient(135deg,#00d59b,#00a879);
}

.reset{
    background:#9d293b;
}

.action:hover{
    transform:translateY(-2px);
}

.error-box{
    margin-bottom:20px;
    padding:16px 20px;

    border-radius:14px;
    background:rgba(220,38,38,.20);
    border:1px solid rgba(255,120,120,.40);
}

.error-box li{
    margin:5px 0 0 20px;
}

.success-page{
    margin-top:25px;
    padding:55px 25px;
    text-align:center;

    background:rgba(0,55,45,.58);
    border:1px solid rgba(0,255,190,.35);
    backdrop-filter:blur(5px);

    border-radius:28px;
    animation:successIn .6s ease;
}

@keyframes successIn{
    from{
        opacity:0;
        transform:scale(.90);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

.success-icon{
    width:95px;
    height:95px;
    margin:0 auto 20px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;
    background:#00d09a;

    font-size:43px;
    box-shadow:0 0 45px rgba(0,210,154,.35);
}

.success-page h2{
    font-size:38px;
    margin-bottom:12px;
}

.success-page p{
    color:#d7e6e3;
    font-size:17px;
    line-height:1.7;
}

.submit-time{
    display:inline-block;
    margin-top:16px;
    padding:9px 15px;

    border-radius:25px;
    color:#8cefff;
    background:rgba(255,255,255,.08);
}

.footer{
    text-align:center;
    color:#d2d9e8;
    text-shadow:0 2px 8px #000;
    margin-top:28px;
    font-size:13px;
}

.splash{
    display:none;

    position:fixed;
    inset:0;
    z-index:9999;

    align-items:center;
    justify-content:center;

    background:rgba(2,5,18,.72);
    backdrop-filter:blur(8px);
}

.splash-content{
    text-align:center;
    animation:splashZoom .45s ease;
}

.splash-icon{
    width:105px;
    height:105px;
    margin:0 auto 18px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;
    background:linear-gradient(135deg,#00c6ff,#7b2cff);

    font-size:47px;
    box-shadow:0 0 60px rgba(0,198,255,.45);
}

.splash h2{
    font-size:32px;
}

.splash p{
    margin-top:8px;
    color:#d0d8ec;
}

@keyframes splashZoom{
    from{
        opacity:0;
        transform:scale(.65);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

@media(max-width:1000px){
    .products{
        grid-template-columns:repeat(2,1fr);
    }

    .steps{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:700px){
    .navbar{
        flex-direction:column;
    }

    .input-grid,
    .choice-grid{
        grid-template-columns:1fr;
    }

    .products{
        grid-template-columns:1fr;
    }

    .steps{
        grid-template-columns:1fr 1fr;
    }

    .form-card{
        padding:18px;
    }

    .hero{
        padding:40px 18px;
    }

    .success-page h2{
        font-size:29px;
    }
}
</style>
</head>

<body>

<div class="page">

    <nav class="navbar">

        <div class="logo">
            <i class="fa-solid fa-cart-shopping"></i>
            <span data-en="SHOPZONE" data-te="షాప్‌జోన్">SHOPZONE</span>
        </div>

        <div class="nav-actions">

            <button class="nav-btn" type="button" onclick="goHome()">
                <i class="fa-solid fa-house"></i>
                <span data-en="Home" data-te="హోమ్">Home</span>
            </button>

            <button class="language-btn" type="button" onclick="toggleLanguage()" id="languageButton">
                తెలుగు
            </button>

            <button class="feedback-open" type="button" onclick="openFeedback()">
                <i class="fa-solid fa-comment-dots"></i>
                <span data-en="Feedback Form" data-te="ఫీడ్‌బ్యాక్ ఫారం">Feedback Form</span>
            </button>

        </div>

    </nav>

    <?php if (!empty($errors)): ?>

        <div class="error-box">
            <strong>
                <i class="fa-solid fa-triangle-exclamation"></i>
                Please complete the required fields.
            </strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo clean($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>

    <?php if ($submitted): ?>

        <!-- FINAL THANK YOU PAGE -->
        <section class="success-page">

            <div class="success-icon">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2
                data-en="Thank You For Your Feedback! 🎉"
                data-te="మీ ఫీడ్‌బ్యాక్‌కు ధన్యవాదాలు! 🎉">
                Thank You For Your Feedback! 🎉
            </h2>

            <p
                data-en="Thank you, CUSTOMER! Your product and delivery feedback has been successfully recorded."
                data-te="ధన్యవాదాలు, CUSTOMER! మీ ఉత్పత్తి మరియు డెలివరీ ఫీడ్‌బ్యాక్ విజయవంతంగా నమోదు చేయబడింది.">
                Thank you, CUSTOMER! Your product and delivery feedback has been successfully recorded.
            </p>

            <p
                data-en="Your response has been saved with your name, product, feedback and exact date & time."
                data-te="మీ పేరు, ఉత్పత్తి, ఫీడ్‌బ్యాక్ మరియు ఖచ్చితమైన తేదీ & సమయంతో మీ స్పందన సేవ్ చేయబడింది.">
                Your response has been saved with your name, product, feedback and exact date & time.
            </p>

            <div class="submit-time">
                <i class="fa-solid fa-clock"></i>
                <?php echo clean($submittedDateTime); ?>
            </div>

            <div style="margin-top:28px;">
                <button class="big-feedback-btn" type="button" onclick="newFeedback()">
                    <i class="fa-solid fa-plus"></i>
                    <span
                        data-en="Give Another Feedback"
                        data-te="మరొక ఫీడ్‌బ్యాక్ ఇవ్వండి">
                        Give Another Feedback
                    </span>
                </button>
            </div>

        </section>

        <script>
            document.addEventListener("DOMContentLoaded", function(){
                const name = <?php echo json_encode($successName); ?>;

                document.querySelectorAll(".success-page [data-en]").forEach(function(el){
                    el.dataset.en = el.dataset.en.replace("CUSTOMER", name);
                    el.dataset.te = el.dataset.te.replace("CUSTOMER", name);
                });

                applyLanguage();
            });
        </script>

    <?php else: ?>

        <!-- HOME / LANDING PAGE -->
        <section class="hero" id="home">

            <div class="hero-content">

                <div class="hero-icon">
                    <i class="fa-solid fa-comments"></i>
                </div>

                <h1
                    data-en="We Value Your Feedback"
                    data-te="మీ ఫీడ్‌బ్యాక్ మాకు విలువైనది">
                    We Value Your Feedback
                </h1>

                <p
                    data-en="Tell us about the product you purchased and your delivery experience. Your feedback helps us improve our service."
                    data-te="మీరు కొనుగోలు చేసిన ఉత్పత్తి మరియు డెలివరీ అనుభవం గురించి మాకు తెలియజేయండి. మీ ఫీడ్‌బ్యాక్ మా సేవలను మెరుగుపరచడంలో సహాయపడుతుంది.">
                    Tell us about the product you purchased and your delivery experience.
                    Your feedback helps us improve our service.
                </p>

                <button class="big-feedback-btn" type="button" onclick="openFeedback()">
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span
                        data-en="Open Feedback Form"
                        data-te="ఫీడ్‌బ్యాక్ ఫారం తెరవండి">
                        Open Feedback Form
                    </span>
                </button>

            </div>

        </section>

        <div class="steps">

            <div class="step">
                <i class="fa-solid fa-box"></i>
                <strong data-en="1. Select Product" data-te="1. ఉత్పత్తిని ఎంచుకోండి">
                    1. Select Product
                </strong>
                <span data-en="Choose the product you purchased" data-te="మీరు కొనుగోలు చేసిన ఉత్పత్తిని ఎంచుకోండి">
                    Choose the product you purchased
                </span>
            </div>

            <div class="step">
                <i class="fa-solid fa-user"></i>
                <strong data-en="2. Customer Details" data-te="2. కస్టమర్ వివరాలు">
                    2. Customer Details
                </strong>
                <span data-en="Tell us who submitted the feedback" data-te="ఫీడ్‌బ్యాక్ ఇచ్చిన వ్యక్తి వివరాలు">
                    Tell us who submitted the feedback
                </span>
            </div>

            <div class="step">
                <i class="fa-solid fa-star"></i>
                <strong data-en="3. Product Feedback" data-te="3. ఉత్పత్తి ఫీడ్‌బ్యాక్">
                    3. Product Feedback
                </strong>
                <span data-en="Quality, price fairness and rating" data-te="నాణ్యత, ధర సరైనదా మరియు రేటింగ్">
                    Quality, price fairness and rating
                </span>
            </div>

            <div class="step">
                <i class="fa-solid fa-truck-fast"></i>
                <strong data-en="4. Delivery Feedback" data-te="4. డెలివరీ ఫీడ్‌బ్యాక్">
                    4. Delivery Feedback
                </strong>
                <span data-en="Time, charges, extra charge and rating" data-te="సమయం, ఛార్జీలు, అదనపు ఛార్జీ మరియు రేటింగ్">
                    Time, charges, extra charge and rating
                </span>
            </div>

        </div>

        <!-- FEEDBACK WIZARD -->
        <div id="feedbackArea">

            <form method="POST" id="feedbackForm" class="form-card">

                <div class="progress">
                    <span id="p1" class="active">
                        <span data-en="1 Product" data-te="1 ఉత్పత్తి">1 Product</span>
                    </span>

                    <span id="p2">
                        <span data-en="2 Customer" data-te="2 కస్టమర్">2 Customer</span>
                    </span>

                    <span id="p3">
                        <span data-en="3 Product Feedback" data-te="3 ఉత్పత్తి ఫీడ్‌బ్యాక్">3 Product Feedback</span>
                    </span>

                    <span id="p4">
                        <span data-en="4 Delivery Feedback" data-te="4 డెలివరీ ఫీడ్‌బ్యాక్">4 Delivery Feedback</span>
                    </span>

                </div>

                <!-- PAGE 1: PRODUCT -->
                <section class="form-page active" id="page1">

                    <h2 class="section-title">
                        <i class="fa-solid fa-box-open"></i>
                        <span data-en="Select Your Product" data-te="మీ ఉత్పత్తిని ఎంచుకోండి">
                            Select Your Product
                        </span>
                    </h2>

                    <p class="section-subtitle"
                       data-en="Select the exact product you purchased. Product prices are not displayed because this form is only for feedback."
                       data-te="మీరు కొనుగోలు చేసిన ఉత్పత్తిని ఎంచుకోండి. ఈ ఫారం ఫీడ్‌బ్యాక్ కోసం మాత్రమే కాబట్టి ఉత్పత్తి ధరలు చూపించబడవు.">
                        Select the exact product you purchased.
                        Product prices are not displayed because this form is only for feedback.
                    </p>

                    <div class="products">

                        <?php foreach ($products as $item): ?>

                            <label class="product-card" onclick="selectProduct(this)">

                                <input
                                    type="radio"
                                    name="product"
                                    value="<?php echo clean($item[0]); ?>"
                                    data-category="<?php echo clean($item[2]); ?>"
                                    data-te="<?php echo clean($item[1]); ?>"
                                    required
                                >

                                <div class="product-check">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <div class="product-icon">
                                    <?php echo $item[3]; ?>
                                </div>

                                <div class="product-name"
                                     data-en="<?php echo clean($item[0]); ?>"
                                     data-te="<?php echo clean($item[1]); ?>">
                                    <?php echo clean($item[0]); ?>
                                </div>

                                <div class="product-category">
                                    <?php echo clean($item[2]); ?>
                                </div>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <input type="hidden" name="category" id="selectedCategory">

                    <div class="input-group" style="margin-top:25px;">

                        <label>
                            <i class="fa-solid fa-calendar-days"></i>
                            <span data-en="Purchase Date" data-te="కొనుగోలు తేదీ">
                                Purchase Date
                            </span>
                        </label>

                        <input type="date" name="purchase_date">

                    </div>

                    <div class="nav-buttons">

                        <button class="action next" type="button" onclick="nextPage(1)">
                            <span data-en="Next: Customer Details" data-te="తర్వాత: కస్టమర్ వివరాలు">
                                Next: Customer Details
                            </span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                    </div>

                </section>

                <!-- PAGE 2: CUSTOMER -->
                <section class="form-page" id="page2">

                    <h2 class="section-title">
                        <i class="fa-solid fa-user-check"></i>
                        <span data-en="Customer Details" data-te="కస్టమర్ వివరాలు">
                            Customer Details
                        </span>
                    </h2>

                    <p class="section-subtitle"
                       data-en="Please enter your details so we know which customer gave this particular feedback."
                       data-te="ఈ ఫీడ్‌బ్యాక్ ఎవరు ఇచ్చారో తెలుసుకోవడానికి మీ వివరాలను నమోదు చేయండి.">
                        Please enter your details so we know which customer gave this particular feedback.
                    </p>

                    <div class="input-grid">

                        <div class="input-group">

                            <label>
                                <i class="fa-solid fa-user"></i>
                                <span data-en="Full Name" data-te="పూర్తి పేరు">Full Name</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                placeholder="Enter your full name"
                                data-placeholder-en="Enter your full name"
                                data-placeholder-te="మీ పూర్తి పేరు నమోదు చేయండి"
                                required
                            >

                        </div>

                        <div class="input-group">

                            <label>
                                <i class="fa-solid fa-phone"></i>
                                <span data-en="Phone Number" data-te="ఫోన్ నంబర్">Phone Number</span>
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                placeholder="Enter mobile number"
                                data-placeholder-en="Enter mobile number"
                                data-placeholder-te="మొబైల్ నంబర్ నమోదు చేయండి"
                                required
                            >

                        </div>

                        <div class="input-group">

                            <label>
                                <i class="fa-solid fa-envelope"></i>
                                <span data-en="Email Address" data-te="ఇమెయిల్ చిరునామా">Email Address</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                placeholder="Enter email address"
                                data-placeholder-en="Enter email address"
                                data-placeholder-te="ఇమెయిల్ చిరునామా నమోదు చేయండి"
                                required
                            >

                        </div>

                    </div>

                    <div class="input-group">

                        <label>
                            <i class="fa-solid fa-box"></i>
                            <span data-en="Selected Product" data-te="ఎంచుకున్న ఉత్పత్తి">
                                Selected Product
                            </span>
                        </label>

                        <div class="selected-product" id="selectedProductDisplay">
                            Please select a product first.
                        </div>

                    </div>

                    <div class="nav-buttons">

                        <button class="action back" type="button" onclick="showPage(1)">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span data-en="Back" data-te="వెనుకకు">Back</span>
                        </button>

                        <button class="action next" type="button" onclick="nextPage(2)">
                            <span data-en="Next: Product Feedback" data-te="తర్వాత: ఉత్పత్తి ఫీడ్‌బ్యాక్">
                                Next: Product Feedback
                            </span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                    </div>

                </section>

                <!-- PAGE 3: PRODUCT FEEDBACK -->
                <section class="form-page" id="page3">

                    <h2 class="section-title">
                        <i class="fa-solid fa-star"></i>
                        <span data-en="Product Feedback" data-te="ఉత్పత్తి ఫీడ్‌బ్యాక్">
                            Product Feedback
                        </span>
                    </h2>

                    <p class="section-subtitle"
                       data-en="Tell us how the product is, how the quality is, whether the price is fair, and give your product rating."
                       data-te="ఉత్పత్తి ఎలా ఉంది, నాణ్యత ఎలా ఉంది, ధర సరైనదా మరియు ఉత్పత్తికి రేటింగ్ ఇవ్వండి.">
                        Tell us how the product is, how the quality is,
                        whether the price is fair, and give your product rating.
                    </p>

                    <!-- PRODUCT QUALITY -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-award"></i>
                            <span data-en="How is the product quality?" data-te="ఉత్పత్తి నాణ్యత ఎలా ఉంది?">
                                How is the product quality?
                            </span>
                        </div>

                        <div class="choice-grid">

                            <div class="choice">
                                <input type="radio" id="qualityExcellent" name="product_quality" value="Excellent" required>
                                <label for="qualityExcellent">
                                    <span data-en="Excellent" data-te="అద్భుతం">Excellent</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="qualityGood" name="product_quality" value="Good">
                                <label for="qualityGood">
                                    <span data-en="Good" data-te="మంచిది">Good</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="qualityAverage" name="product_quality" value="Average">
                                <label for="qualityAverage">
                                    <span data-en="Average" data-te="సగటు">Average</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="qualityPoor" name="product_quality" value="Poor">
                                <label for="qualityPoor">
                                    <span data-en="Poor" data-te="బాగోలేదు">Poor</span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- PRICE FAIRNESS -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-scale-balanced"></i>
                            <span data-en="Was the price fair for this product?"
                                  data-te="ఈ ఉత్పత్తికి ధర సరైనదిగా అనిపించిందా?">
                                Was the price fair for this product?
                            </span>
                        </div>

                        <div class="yesno">

                            <div>
                                <input type="radio" id="priceYes" name="price_fair" value="Yes" required>
                                <label for="priceYes">
                                    <span data-en="👍 Yes, Fair" data-te="👍 అవును, సరైన ధర">
                                        👍 Yes, Fair
                                    </span>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="priceNo" name="price_fair" value="No">
                                <label for="priceNo">
                                    <span data-en="👎 No, Too High" data-te="👎 కాదు, ఎక్కువ ధర">
                                        👎 No, Too High
                                    </span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- PACKAGING -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-box-open"></i>
                            <span data-en="How was the product packaging?"
                                  data-te="ఉత్పత్తి ప్యాకేజింగ్ ఎలా ఉంది?">
                                How was the product packaging?
                            </span>
                        </div>

                        <div class="choice-grid">

                            <div class="choice">
                                <input type="radio" id="packExcellent" name="packaging" value="Excellent" required>
                                <label for="packExcellent">
                                    <span data-en="Excellent" data-te="అద్భుతం">Excellent</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="packGood" name="packaging" value="Good">
                                <label for="packGood">
                                    <span data-en="Good" data-te="మంచిది">Good</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="packAverage" name="packaging" value="Average">
                                <label for="packAverage">
                                    <span data-en="Average" data-te="సగటు">Average</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="packPoor" name="packaging" value="Poor">
                                <label for="packPoor">
                                    <span data-en="Poor" data-te="బాగోలేదు">Poor</span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- PRODUCT STAR RATING -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-star"></i>
                            <span data-en="Rate the product"
                                  data-te="ఉత్పత్తికి రేటింగ్ ఇవ్వండి">
                                Rate the product
                            </span>
                        </div>

                        <div class="stars">

                            <input type="radio" id="productStar5" name="product_rating" value="5" required>
                            <label for="productStar5">★</label>

                            <input type="radio" id="productStar4" name="product_rating" value="4">
                            <label for="productStar4">★</label>

                            <input type="radio" id="productStar3" name="product_rating" value="3">
                            <label for="productStar3">★</label>

                            <input type="radio" id="productStar2" name="product_rating" value="2">
                            <label for="productStar2">★</label>

                            <input type="radio" id="productStar1" name="product_rating" value="1">
                            <label for="productStar1">★</label>

                        </div>

                        <div class="rating-note"
                             data-en="1 = Poor &nbsp; | &nbsp; 5 = Excellent"
                             data-te="1 = బాగోలేదు &nbsp; | &nbsp; 5 = అద్భుతం">
                            1 = Poor &nbsp; | &nbsp; 5 = Excellent
                        </div>

                    </div>

                    <!-- PRODUCT WRITTEN FEEDBACK -->
                    <div class="input-group">

                        <label>
                            <i class="fa-solid fa-comment"></i>
                            <span data-en="What do you think about the product?"
                                  data-te="ఉత్పత్తి గురించి మీ అభిప్రాయం ఏమిటి?">
                                What do you think about the product?
                            </span>
                        </label>

                        <textarea
                            name="product_feedback"
                            rows="5"
                            placeholder="Tell us about the product..."
                            data-placeholder-en="Tell us about the product..."
                            data-placeholder-te="ఉత్పత్తి గురించి మీ అభిప్రాయాన్ని తెలియజేయండి..."
                            required
                        ></textarea>

                    </div>

                    <div class="nav-buttons">

                        <button class="action back" type="button" onclick="showPage(2)">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span data-en="Back" data-te="వెనుకకు">Back</span>
                        </button>

                        <button class="action next" type="button" onclick="nextPage(3)">
                            <span data-en="Next: Delivery Feedback" data-te="తర్వాత: డెలివరీ ఫీడ్‌బ్యాక్">
                                Next: Delivery Feedback
                            </span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                    </div>

                </section>

                <!-- PAGE 4: DELIVERY FEEDBACK -->
                <section class="form-page" id="page4">

                    <h2 class="section-title">
                        <i class="fa-solid fa-truck-fast"></i>
                        <span data-en="Delivery Feedback" data-te="డెలివరీ ఫీడ్‌బ్యాక్">
                            Delivery Feedback
                        </span>
                    </h2>

                    <p class="section-subtitle"
                       data-en="Now tell us about the delivery: timing, delivery charges, extra charges, delivery person service and rating."
                       data-te="ఇప్పుడు డెలివరీ గురించి తెలియజేయండి: సమయం, డెలివరీ ఛార్జీలు, అదనపు ఛార్జీలు, డెలివరీ వ్యక్తి సేవ మరియు రేటింగ్.">
                        Now tell us about the delivery: timing, delivery charges,
                        extra charges, delivery person service and rating.
                    </p>

                    <!-- ON TIME -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-clock"></i>
                            <span data-en="Was the product delivered on time?"
                                  data-te="ఉత్పత్తి సమయానికి డెలివరీ చేయబడిందా?">
                                Was the product delivered on time?
                            </span>
                        </div>

                        <div class="yesno">

                            <div>
                                <input type="radio" id="ontimeYes" name="delivered_on_time" value="Yes" required>
                                <label for="ontimeYes">
                                    <span data-en="✅ Yes" data-te="✅ అవును">✅ Yes</span>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="ontimeNo" name="delivered_on_time" value="No">
                                <label for="ontimeNo">
                                    <span data-en="❌ No" data-te="❌ కాదు">❌ No</span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- DELIVERY CHARGES -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-money-bill"></i>
                            <span data-en="Are the delivery charges okay?"
                                  data-te="డెలివరీ ఛార్జీలు సరైనవిగా ఉన్నాయా?">
                                Are the delivery charges okay?
                            </span>
                        </div>

                        <div class="yesno">

                            <div>
                                <input type="radio" id="chargesOkay" name="delivery_charges" value="Okay" required>
                                <label for="chargesOkay">
                                    <span data-en="👍 Yes, Okay" data-te="👍 అవును, సరైనవి">
                                        👍 Yes, Okay
                                    </span>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="chargesHigh" name="delivery_charges" value="Too High">
                                <label for="chargesHigh">
                                    <span data-en="👎 Too High" data-te="👎 చాలా ఎక్కువ">
                                        👎 Too High
                                    </span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- EXTRA CHARGE -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span data-en="Did the delivery person charge any extra amount?"
                                  data-te="డెలివరీ వ్యక్తి అదనపు డబ్బు వసూలు చేశారా?">
                                Did the delivery person charge any extra amount?
                            </span>
                        </div>

                        <div class="yesno">

                            <div>
                                <input type="radio" id="extraNo" name="extra_charge" value="No" required>
                                <label for="extraNo">
                                    <span data-en="✅ No Extra Charge" data-te="✅ అదనపు ఛార్జీ లేదు">
                                        ✅ No Extra Charge
                                    </span>
                                </label>
                            </div>

                            <div>
                                <input type="radio" id="extraYes" name="extra_charge" value="Yes">
                                <label for="extraYes">
                                    <span data-en="⚠️ Yes, Extra Charge" data-te="⚠️ అవును, అదనపు ఛార్జీ">
                                        ⚠️ Yes, Extra Charge
                                    </span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- DELIVERY PERSON -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-person"></i>
                            <span data-en="How was the delivery person's service?"
                                  data-te="డెలివరీ వ్యక్తి సేవ ఎలా ఉంది?">
                                How was the delivery person's service?
                            </span>
                        </div>

                        <div class="choice-grid">

                            <div class="choice">
                                <input type="radio" id="personExcellent" name="delivery_person" value="Excellent" required>
                                <label for="personExcellent">
                                    <span data-en="Excellent" data-te="అద్భుతం">Excellent</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="personGood" name="delivery_person" value="Good">
                                <label for="personGood">
                                    <span data-en="Good" data-te="మంచిది">Good</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="personAverage" name="delivery_person" value="Average">
                                <label for="personAverage">
                                    <span data-en="Average" data-te="సగటు">Average</span>
                                </label>
                            </div>

                            <div class="choice">
                                <input type="radio" id="personPoor" name="delivery_person" value="Poor">
                                <label for="personPoor">
                                    <span data-en="Poor" data-te="బాగోలేదు">Poor</span>
                                </label>
                            </div>

                        </div>

                    </div>

                    <!-- DELIVERY RATING -->
                    <div class="input-group">

                        <div class="question">
                            <i class="fa-solid fa-star"></i>
                            <span data-en="Rate the delivery service"
                                  data-te="డెలివరీ సేవకు రేటింగ్ ఇవ్వండి">
                                Rate the delivery service
                            </span>
                        </div>

                        <div class="stars">

                            <input type="radio" id="deliveryStar5" name="delivery_rating" value="5" required>
                            <label for="deliveryStar5">★</label>

                            <input type="radio" id="deliveryStar4" name="delivery_rating" value="4">
                            <label for="deliveryStar4">★</label>

                            <input type="radio" id="deliveryStar3" name="delivery_rating" value="3">
                            <label for="deliveryStar3">★</label>

                            <input type="radio" id="deliveryStar2" name="delivery_rating" value="2">
                            <label for="deliveryStar2">★</label>

                            <input type="radio" id="deliveryStar1" name="delivery_rating" value="1">
                            <label for="deliveryStar1">★</label>

                        </div>

                    </div>

                    <!-- DELIVERY WRITTEN FEEDBACK -->
                    <div class="input-group">

                        <label>
                            <i class="fa-solid fa-comment-dots"></i>
                            <span data-en="What do you think about the delivery?"
                                  data-te="డెలివరీ గురించి మీ అభిప్రాయం ఏమిటి?">
                                What do you think about the delivery?
                            </span>
                        </label>

                        <textarea
                            name="delivery_feedback"
                            rows="5"
                            placeholder="Tell us about the delivery experience..."
                            data-placeholder-en="Tell us about the delivery experience..."
                            data-placeholder-te="డెలివరీ అనుభవం గురించి తెలియజేయండి..."
                            required
                        ></textarea>

                    </div>

                    <div class="nav-buttons">

                        <button class="action back" type="button" onclick="showPage(3)">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span data-en="Back" data-te="వెనుకకు">Back</span>
                        </button>

                        <button class="action reset" type="reset" onclick="resetFormWizard()">
                            <i class="fa-solid fa-rotate"></i>
                            <span data-en="Reset" data-te="రిసెట్">Reset</span>
                        </button>

                        <button class="action submit" type="submit" name="submit_feedback">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span data-en="Submit Feedback" data-te="ఫీడ్‌బ్యాక్ సమర్పించండి">
                                Submit Feedback
                            </span>
                        </button>

                    </div>

                </section>

            </form>

        </div>

    <?php endif; ?>

    <div class="footer">
        <i class="fa-solid fa-shield-halved"></i>
        <span
            data-en="Your feedback is securely recorded with the customer, product and exact date & time."
            data-te="మీ ఫీడ్‌బ్యాక్ కస్టమర్, ఉత్పత్తి మరియు ఖచ్చితమైన తేదీ & సమయంతో నమోదు చేయబడుతుంది.">
            Your feedback is securely recorded with the customer, product and exact date & time.
        </span>
    </div>

</div>

<!-- SHORT ATTRACTIVE FEEDBACK OPENING SCREEN -->
<div id="feedbackSplash" class="splash">

    <div class="splash-content">

        <div class="splash-icon">
            <i class="fa-solid fa-comments"></i>
        </div>

        <h2
            data-en="Opening Feedback Form..."
            data-te="ఫీడ్‌బ్యాక్ ఫారం తెరవబడుతోంది...">
            Opening Feedback Form...
        </h2>

        <p
            data-en="Please wait a moment..."
            data-te="దయచేసి కొద్దిసేపు వేచి ఉండండి...">
            Please wait a moment...
        </p>

    </div>

</div>

<script>
let currentPage = 1;
let language = "en";

/* ------------------------------------------
   LANGUAGE
------------------------------------------ */

function toggleLanguage(){

    language = language === "en" ? "te" : "en";

    applyLanguage();

    const button = document.getElementById("languageButton");

    if(language === "en"){
        button.innerHTML = "తెలుగు";
    }else{
        button.innerHTML = "English";
    }
}

function applyLanguage(){

    document.querySelectorAll("[data-en][data-te]").forEach(function(el){

        if(el.tagName === "INPUT" || el.tagName === "TEXTAREA"){
            return;
        }

        el.innerHTML = el.getAttribute(
            language === "en" ? "data-en" : "data-te"
        );
    });

    document.querySelectorAll("[data-placeholder-en][data-placeholder-te]").forEach(function(el){

        el.placeholder = el.getAttribute(
            language === "en"
                ? "data-placeholder-en"
                : "data-placeholder-te"
        );
    });

    document.documentElement.lang =
        language === "en" ? "en" : "te";
}

/* ------------------------------------------
   HOME
------------------------------------------ */

function goHome(){

    const area = document.getElementById("feedbackArea");

    if(area){
        area.style.display = "none";
    }

    document.getElementById("home").scrollIntoView({
        behavior:"smooth",
        block:"start"
    });
}

/* ------------------------------------------
   OPEN FEEDBACK
------------------------------------------ */

function openFeedback(){

    const splash = document.getElementById("feedbackSplash");
    const area = document.getElementById("feedbackArea");

    if(!splash || !area){
        return;
    }

    splash.style.display = "flex";
    splash.style.opacity = "1";

    setTimeout(function(){

        splash.style.opacity = "0";
        splash.style.transition = "opacity .25s ease";

        setTimeout(function(){

            splash.style.display = "none";
            splash.style.transition = "";

            area.style.display = "block";

            showPage(1);

        },260);

    },650);
}

/* ------------------------------------------
   PRODUCT SELECTION
------------------------------------------ */

function selectProduct(card){

    document.querySelectorAll(".product-card").forEach(function(item){
        item.classList.remove("selected");
    });

    card.classList.add("selected");

    const radio = card.querySelector("input[type=radio]");

    if(radio){
        radio.checked = true;

        document.getElementById("selectedCategory").value =
            radio.getAttribute("data-category");

        const selectedProduct =
            document.getElementById("selectedProductDisplay");

        if(selectedProduct){

            if(language === "en"){
                selectedProduct.textContent = radio.value;
            }else{
                selectedProduct.textContent =
                    radio.getAttribute("data-te");
            }
        }
    }
}

/* ------------------------------------------
   PAGE NAVIGATION
------------------------------------------ */

function showPage(page){

    currentPage = page;

    document.querySelectorAll(".form-page").forEach(function(section){
        section.classList.remove("active");
    });

    const target = document.getElementById("page" + page);

    if(target){
        target.classList.add("active");
    }

    for(let i = 1; i <= 4; i++){

        const progress = document.getElementById("p" + i);

        if(progress){
            if(i <= page){
                progress.classList.add("active");
            }else{
                progress.classList.remove("active");
            }
        }
    }

    const area = document.getElementById("feedbackArea");

    if(area){
        area.scrollIntoView({
            behavior:"smooth",
            block:"start"
        });
    }

    applyLanguage();
}

function nextPage(page){

    const form = document.getElementById("feedbackForm");

    /* Page 1 -> Page 2 */
    if(page === 1){

        const product =
            document.querySelector('input[name="product"]:checked');

        if(!product){

            alert(
                language === "en"
                    ? "Please select the product first."
                    : "దయచేసి ముందుగా ఉత్పత్తిని ఎంచుకోండి."
            );

            return;
        }

        document.getElementById("selectedCategory").value =
            product.getAttribute("data-category");

        const display =
            document.getElementById("selectedProductDisplay");

        display.textContent =
            language === "en"
                ? product.value
                : product.getAttribute("data-te");

        showPage(2);

        return;
    }

    /* Page 2 -> Page 3 */
    if(page === 2){

        const name = form.querySelector('input[name="name"]');
        const phone = form.querySelector('input[name="phone"]');
        const email = form.querySelector('input[name="email"]');

        if(!name.value.trim()){
            alert(language === "en"
                ? "Please enter your full name."
                : "దయచేసి మీ పూర్తి పేరు నమోదు చేయండి.");
            name.focus();
            return;
        }

        if(!phone.value.trim()){
            alert(language === "en"
                ? "Please enter your phone number."
                : "దయచేసి మీ ఫోన్ నంబర్ నమోదు చేయండి.");
            phone.focus();
            return;
        }

        if(!email.value.trim()){
            alert(language === "en"
                ? "Please enter your email address."
                : "దయచేసి మీ ఇమెయిల్ చిరునామా నమోదు చేయండి.");
            email.focus();
            return;
        }

        if(!email.checkValidity()){

            alert(language === "en"
                ? "Please enter a valid email address."
                : "దయచేసి సరైన ఇమెయిల్ చిరునామా నమోదు చేయండి.");

            email.focus();
            return;
        }

        showPage(3);

        return;
    }

    /* Page 3 -> Page 4 */
    if(page === 3){

        const quality =
            document.querySelector('input[name="product_quality"]:checked');

        const price =
            document.querySelector('input[name="price_fair"]:checked');

        const packaging =
            document.querySelector('input[name="packaging"]:checked');

        const rating =
            document.querySelector('input[name="product_rating"]:checked');

        const feedback =
            form.querySelector('textarea[name="product_feedback"]');

        if(!quality){
            alert(language === "en"
                ? "Please select the product quality."
                : "దయచేసి ఉత్పత్తి నాణ్యతను ఎంచుకోండి.");
            return;
        }

        if(!price){
            alert(language === "en"
                ? "Please tell us whether the product price was fair."
                : "దయచేసి ఉత్పత్తి ధర సరైనదో కాదో ఎంచుకోండి.");
            return;
        }

        if(!packaging){
            alert(language === "en"
                ? "Please select the packaging quality."
                : "దయచేసి ప్యాకేజింగ్ నాణ్యతను ఎంచుకోండి.");
            return;
        }

        if(!rating){
            alert(language === "en"
                ? "Please give the product a rating."
                : "దయచేసి ఉత్పత్తికి రేటింగ్ ఇవ్వండి.");
            return;
        }

        if(!feedback.value.trim()){
            alert(language === "en"
                ? "Please write your product feedback."
                : "దయచేసి మీ ఉత్పత్తి ఫీడ్‌బ్యాక్ రాయండి.");
            feedback.focus();
            return;
        }

        showPage(4);

        return;
    }
}

/* ------------------------------------------
   RESET
------------------------------------------ */

function resetFormWizard(){

    setTimeout(function(){

        document.querySelectorAll(".product-card").forEach(function(card){
            card.classList.remove("selected");
        });

        const category = document.getElementById("selectedCategory");

        if(category){
            category.value = "";
        }

        const productDisplay =
            document.getElementById("selectedProductDisplay");

        if(productDisplay){
            productDisplay.textContent =
                language === "en"
                    ? "Please select a product first."
                    : "దయచేసి ముందుగా ఉత్పత్తిని ఎంచుకోండి.";
        }

        showPage(1);

    },50);
}

function newFeedback(){

    window.location.href = window.location.pathname;
}

/* ------------------------------------------
   SERVER VALIDATION ERROR
------------------------------------------ */

<?php if (!empty($errors)): ?>

document.addEventListener("DOMContentLoaded", function(){

    const area = document.getElementById("feedbackArea");

    if(area){
        area.style.display = "block";
        showPage(4);
    }

});

<?php endif; ?>

/* Start in English */
document.addEventListener("DOMContentLoaded", function(){
    applyLanguage();
});
</script>

</body>
</html>
