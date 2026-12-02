<?php
include 'connection.php';
$result = mysqli_query($link, "SELECT * FROM images ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Gallery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #a3c4d4;
            color: #333;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .gallery img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            margin: 10px;
            border: 2px solid #ddd; 
            border-radius: 5px;
            transition: transform 0.2s;
        }
        .gallery img:hover {
            transform: scale(1.1);
        }
        .gallery { 
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px auto;
        }
        button {
            padding: 7px 12px;
            font-size: 12px;
            background-color: #555;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #333;
        }
    </style>
</head>
<body>
    <div style="text-align: right; margin: 20px;">
        <a href="logout.php" style="text-decoration: none;">
            <button>Logout</button>
        </a>
    </div>
    <h1>Image Gallery</h1>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="image" required>
        <button type="submit">Upload</button>
    </form>
    <h2>Testy Flavor</h2>
    <h3> Where Health Meets Deliciousness :) <h3>
    <div class="gallery">
        <?php 
        if ($result && mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)): 
                $imagePath = "image/" . $row['filename'];     
        ?>
                <div style="text-align: center; margin-bottom: 15px;">
                    <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="image">
                    <form method="POST" action="delete.php">
                        <input type="hidden" name="image_id" value="<?php echo $row['id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                </div>
        <?php 
            endwhile; 
        else:
        ?>
            <p>No images found in the gallery.</p>
        <?php endif; ?>
    </div>
</body>
</html>