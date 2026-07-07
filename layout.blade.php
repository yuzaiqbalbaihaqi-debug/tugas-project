<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelance Web</title>

    <style>

    /* BODY*/
    body {
        font-family: Arial, sans-serif;
        background-color: #0f1011;
        margin: 0;
        padding: 0;
    }

    /*JUDUL SECTION*/
    .section-title {
        text-align: center;
        color: #fafafa;
        font-size: 32px;
        font-weight: bold;
        margin: 30px 0 20px;
    }


    /*ABOUT */
    .about-text {
        padding: 30px;
        color: white;
    }

    .stats {
        text-align: center;
        background-color: #342f2f;
        color: #f0941f;
        padding: 30px;
        border-radius: 10px;
    }

    /* CONTACT */
    .contact {
        background: #242121;
        color: #fafafa;
        width: 450px;
        max-width: 80%;
        margin: 20px auto;
        padding: 20px;
        border-radius: 50px;
        box-shadow: 0 0 10px rgba(230, 16, 16, 0.04);
    }

    .contact p {
        color: white;
    }

    .contact input,
    .contact textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        box-sizing: border-box;
        border-radius: 8px;
        border: 1px solid #f0941f;
        background-color: #0a0a0a;
        color: white;
    }

    .contact-info p{
    color: #ffffff;
    font-size: 15px;
    margin: 5px 0;
    }


    /* BUTTON */
    button {
        background-color: #f0941f;
        color: #fafafa;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background-color: #cf7c14;
    }


    /*TESTIMONIAL*/

    .container {
    width: 80%;
    margin: auto;
    }

    .card {
    background-color: #2d2626;
    color: #fafafa;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    }

    .name {
    font-weight: bold;
    color: #f0941f;
    }

    .stars {
    color: gold;
    }

/* Form Testimonial */
    .testimonial-form {
    margin-top: 15px;
    }

    .testimonial-form label {
    display: block;
    color: white;
    font-weight: bold;
    margin-bottom: 5px;
    }

    .testimonial-form input,
    .testimonial-form textarea,
    .testimonial-form select {
         width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        box-sizing: border-box;
        border-radius: 8px;
        border: 1px solid #f0941f;
        background-color: #414951;
        color: white;
    }

.testimonial-form textarea {
    resize: vertical;
}

.testimonial-form button {
    width: 100%;
    background-color: #f0941f;
    color: white;
    padding: 5px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}

.testimonial-form button:hover {
    background-color: #d67f10;
}

 </style>
<body>


@include('about')

@include('contact')

@include('testimonial')

</body>
</html>