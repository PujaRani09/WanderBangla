<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $conn = new mysqli("localhost", "root", "", "wanderbangla");
    $conn->set_charset("utf8mb4");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $fullname = trim($_POST["fullname"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $destination = trim($_POST["destination"] ?? "");
        $travel_date = $_POST["travel_date"] ?? "";
        $people = (int)($_POST["people"] ?? 0);
        $requests = trim($_POST["requests"] ?? "");

        if (
            $fullname != "" &&
            filter_var($email, FILTER_VALIDATE_EMAIL) &&
            $phone != "" &&
            $destination != "" &&
            $travel_date >= date("Y-m-d") &&
            $people >= 1 &&
            $people <= 50
        ) {

            $stmt = $conn->prepare(
                "INSERT INTO booking_requests
                (fullname, email, phone, destination, travel_date, people, requests)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssis",
                $fullname,
                $email,
                $phone,
                $destination,
                $travel_date,
                $people,
                $requests
            );

            $stmt->execute();

            echo "<h1>Booking Successful!</h1>";
            echo "<p>Your booking request has been saved.</p>";

            $stmt->close();

        } else {
            echo "Please enter valid booking information.";
        }

    } else {
        echo "Please submit the booking form first.";
    }

    $conn->close();

} catch (Throwable $e) {

    echo "<h2>Booking Error</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";

}

?>