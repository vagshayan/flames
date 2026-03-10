<?php
// ---------- ENCRYPTION FUNCTIONS ----------
function encryptData($data) {
    $secret_key = "FLAMES_SECRET_KEY_2026";
    $secret_iv  = "FLAMES_SECRET_IV";

    $key = hash('sha256', $secret_key);
    $iv  = substr(hash('sha256', $secret_iv), 0, 16);

    return openssl_encrypt($data, "AES-256-CBC", $key, 0, $iv);
}

function decryptData($data) {
    $secret_key = "FLAMES_SECRET_KEY_2026";
    $secret_iv  = "FLAMES_SECRET_IV";

    $key = hash('sha256', $secret_key);
    $iv  = substr(hash('sha256', $secret_iv), 0, 16);

    return openssl_decrypt($data, "AES-256-CBC", $key, 0, $iv);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flames</title>

    <link rel="icon" href="icons8-couple-1001.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="bootstrap.min.css" rel="stylesheet">
    <link href="aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main { flex: 1; }
        .form-box { max-width: 350px; margin: auto; }
        .form-control {
            border-radius: 15px;
            background-color: lightpink;
        }
        .result-box {
            margin-top: 20px;
            padding: 15px;
            border-radius: 12px;
            background: #f8f9fa;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            text-align: center;
        }
        footer {
            margin-top: auto;
            background: #f8f9fa;
        }
    </style>
</head>

<body>

<header class="fixed-top bg-white shadow-sm">
    <div class="container d-flex align-items-center py-2">
        <img src="icons8-couple-1001.png" width="45" class="me-2 rounded">
        <h4 class="m-0 fw-bold">Flames</h4>
    </div>
</header>

<main class="pt-5 mt-5">
<section class="container">
<div class="row align-items-center">

<div class="col-lg-6 text-center mt-5">
<h1 class="mb-4">Check your Flames</h1>

<form method="post" class="form-box">

<?php
$nameValue = $_POST['name'] ?? '';
$partnerValue = $_POST['partner_name'] ?? '';
$relationshipResult = '';

if (isset($_POST['submit'])) {

    $connect = mysqli_connect(
        "fdb1028.awardspace.net",
        "4517539_flames",
        "Vagshi@2002",
        "4517539_flames"
    );

    if (!$connect) {
        echo "<div class='result-box text-danger'>Database connection failed</div>";
        exit;
    }

    $name1 = mysqli_real_escape_string($connect, $_POST['name']);
    $partner1 = mysqli_real_escape_string($connect, $_POST['partner_name']);

    // ---- FLAMES LOGIC ----
    $name = strtolower(str_replace(" ", "", $name1));
    $partner = strtolower(str_replace(" ", "", $partner1));

    $nameArr = str_split($name);
    $partnerArr = str_split($partner);
    $count = 0;

    foreach ($nameArr as $c) {
        if (($key = array_search($c, $partnerArr)) !== false) {
            $count++;
            unset($partnerArr[$key]);
            $partnerArr = array_values($partnerArr);
        }
    }

    $FLAMES = ["Friend","Lover","Arranged Marriage","Marriage","Enemy","Sister"];

    while (count($FLAMES) > 1) {
        $index = ($count - 1) % count($FLAMES);
        array_splice($FLAMES, $index, 1);
        $FLAMES = array_merge(
            array_slice($FLAMES, $index),
            array_slice($FLAMES, 0, $index)
        );
    }

    $relationshipResult = $FLAMES[0];

    // ---- ENCRYPT DATA ----
    $encName     = encryptData($name1);
    $encPartner = encryptData($partner1);
    $encResult  = encryptData($relationshipResult);

    mysqli_query(
        $connect,
        "INSERT INTO couple (name, partner_name, relationship)
         VALUES ('$encName','$encPartner','$encResult')"
    );

    mysqli_close($connect);
}
?>

<label class="fw-semibold fs-4">Enter your name</label>
<input type="text" name="name" class="form-control form-control-lg mb-3"
       value="<?php echo htmlspecialchars($nameValue); ?>" required>

<label class="fw-semibold fs-4">Partner's name</label>
<input type="text" name="partner_name" class="form-control form-control-lg mb-3"
       value="<?php echo htmlspecialchars($partnerValue); ?>" required>

<div class="d-flex justify-content-between">
    <input type="reset" class="btn btn-danger">
    <input type="submit" name="submit" class="btn btn-primary">
</div>

<?php if ($relationshipResult) { ?>
<div class="result-box">
    💖 <strong>The relationship between</strong><br>
    <span class="text-primary fw-semibold"><?php echo htmlspecialchars($nameValue); ?></span> &
    <span class="text-primary fw-semibold"><?php echo htmlspecialchars($partnerValue); ?></span><br><br>
    <span class="fs-4 fw-bold text-danger"><?php echo $relationshipResult; ?></span>
</div>
<?php } ?>

</form>
</div>

<div class="col-lg-6 text-center mt-2" data-aos="zoom-out">
    <img src="pngtree-love-cartoon-couple-avatar-png-image_2511117.jpg"
         class="img-fluid" style="max-width:80%;">
</div>

</div>
</section>
</main>

<footer class="text-center py-3 text-muted">
    © Flames — All Rights Reserved
</footer>

<script src="bootstrap.bundle.min.js"></script>
<script src="aos.js"></script>
<script>
AOS.init({ duration:1000, once:false });
</script>

</body>
</html>
