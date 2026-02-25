<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $to = "info@space-catering.com";   // 
    $subject = "طلب عرض سعر جديد من الموقع";

    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
    $city    = $_POST['city'];
    $service = $_POST['service'];
    $guests  = $_POST['guests'];
    $date    = $_POST['date'];
    $message = $_POST['message'];

    $body = "
    اسم العميل: $name
    رقم الجوال: $phone
    البريد الإلكتروني: $email
    المدينة: $city
    نوع الخدمة: $service
    عدد الضيوف: $guests
    تاريخ المناسبة: $date
    تفاصيل إضافية: $message
    ";

    $headers = "From: website@space-catering.com";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: contact.html?success=1");
		mail($email, "تم استلام طلبك", "شكراً لتواصلك معنا، سنرد عليك قريباً.");
    } else {
        header("Location: contact.html?error=1");
    }
}
?>