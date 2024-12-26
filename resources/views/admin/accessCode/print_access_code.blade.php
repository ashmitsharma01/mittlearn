<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Access Codes</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .page {
            position: relative;
            height: 100vh;
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        .content {
            position: absolute;
            top: 131mm; /* Position from top */
            left: 20mm; /* Position from left */
            text-align: left; /* Align text */
        }

        h1 {
            font-size: 3rem;
            margin: 0;
        }
    </style>
</head>

<body>
    @foreach ($accessCodes as $code)
        <div class="page">
            <div class="content">
                <h1>{{ $code->access_code }}</h1>
            </div>
        </div>
    @endforeach
    <script>
        window.print(); // Trigger the print dialog
    </script>
</body>

</html>
