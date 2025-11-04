<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="includes/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMVASI Alumni Club</title>
</head>
<?php
// Dynamically set page body class
$page_class = ''; // default

// Determine page based on current PHP file
$current_page = basename($_SERVER['PHP_SELF']);

if ($current_page == 'index.php') {
    $page_class = 'index-page';
} elseif ($current_page == 'register.php') {
    $page_class = 'register-page';
} elseif ($current_page == 'affiliate.php') {
    $page_class = 'affiliate-page';
} elseif ($current_page == 'gala.php') {
    $page_class = 'gala-page';
} elseif ($current_page == 'thank_you.php') {
    $page_class = 'thankyou-page';
}
?>

<body class="<?php echo $page_class; ?>">

    <header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="subscription.php">Subscription</a></li>
                <li><a href="affiliate.php">Affiliate Program</a></li>
                <li><a href="book_carwash.php">Premium Autospa</a></li>
                <li><a href="coffee_shop.php">The Coffee Shop</a></li>
                <li><a href="merchandise.php">Unimerch Campus Drip</a></li>
                <li><a href="gala.php">Alumni Gala Dinner</a></li>
                <li><a href="alumni_crowdfunding.php">Investment Scheme</a></li>
                <li><a href="univibes.php">Univibes</a></li>
                
            </ul>
        </nav>
    </header>

