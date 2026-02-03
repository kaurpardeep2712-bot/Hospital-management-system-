<?php
include('component/header.php');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $city = mysqli_real_escape_string($conn, $_POST["city"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    $sql = "INSERT INTO contact_queries (name, email, address, city, message)
            VALUES ('$name', '$email', '$address', '$city', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="/hospital/css/contact.css">
</head>
<body>
    <div class="container-fluid img4">
        <div class="row">
            <div class="col contact">
                <h1 class="text-white">CONTACT US</h1>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row d-flex">
            <form class="row g-2 bg-light mt-5 justify-content-evently" style="width: 700px; height:500px" method="POST" action="">
                <div class="col-md-6">
                    <label for="inputname" class="form-label">NAME</label>
                    <input type="text" class="form-control" id="inputname" name="name" required>
                </div>
                <div class="col-md-6">
                    <label for="inputemail4" class="form-label">EMAIL</label>
                    <input type="email" class="form-control" id="inputemail4" name="email" required>
                </div>
                <div class="col-12">
                    <label for="inputAddress2" class="form-label">Address</label>
                    <input type="text" class="form-control" id="inputAddress2" name="address">
                </div>
                <div class="col-md-6">
                    <label for="inputCity" class="form-label">City</label>
                    <input type="text" class="form-control" id="inputCity" name="city">
                </div>
                <div class="col-md-6">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Send</button>
                </div>
            </form>

            <div class="col mt-5 g-5 justify-content-evently">
                <h4 class="text-success">-- Contact Us --</h4>
                <h1 class="fs-1 fw-bold">Find us here. Make real results happen.</h1>
                <div class="container mt-4 d-flex justify-content-between">
                    <div class="row">
                        <!-- Opening Hours -->
                        <div class="col-md-5">
                            <div class="opening-hours-box">
                                <h4>Opening Hours</h4>
                                <div class="time-row"><span>Monday</span><span>8:00 - 21:00</span></div>
                                <div class="time-row"><span>Tue-Sat</span><span>9:00 - 21:00</span></div>
                                <div class="time-row"><span>Sunday</span><span>Closed</span></div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="col-md-6">
                            <div class="contact-info ms-5">
                                <div class="contact-item">
                                    <i class="fas fa-phone-alt"></i>
                                    <div>
                                        <p class="mb-0">+1 (888) 123-5678</p>
                                        <p class="mb-0">(+44) 123 456 789</p>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <p class="mb-0">info@example.com</p>
                                        <p class="mb-0">contact@example.com</p>
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <div>
                                        <p class="mb-0">Guild Street 51, North Town</p>
                                        <p class="mb-0">London-06192, UK</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="row justify-content-evenly">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27387.908570828604!2d75.8366764347656!3d30.900964999999985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391a837462345a7d%3A0x681102348ec60610!2sLudhiana%2C%20Punjab!5e0!3m2!1sen!2sin!4v1743245559076!5m2!1sen!2sin" width="1000" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-4"></iframe>
            </div>
        </div>
    </div>
</body>
</html>
<?php
include('./component/footer.php');
?>
