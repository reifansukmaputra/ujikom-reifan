<!DOCTYPE html>
<html>
<head>
    <title>Test Upload</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        form { border: 1px solid #ccc; padding: 20px; }
        input[type="file"] { margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .result { margin-top: 20px; padding: 10px; background: #f8f9fa; border: 1px solid #dee2e6; }
    </style>
</head>
<body>
    <h1>Test Upload</h1>
    <form action="/test-upload" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label>Pilih Gambar:</label><br>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <div>
            <button type="submit">Upload</button>
        </div>
    </form>
    
    <div class="result">
        <h3>Debug Info:</h3>
        <p>Form action: /test-upload</p>
        <p>Method: POST</p>
        <p>Enctype: multipart/form-data</p>
        <p>CSRF Token: {{ csrf_token() }}</p>
    </div>
</body>
</html>
