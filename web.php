<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM memories ORDER BY upload_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sweet Memora</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #ffb6c1, #ffe4e1);
    min-height:100vh;
}

/* Navbar */
.navbar{
    background: rgba(0,0,0,0.85);
    padding:15px;
    text-align:center;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin:0 15px;
    font-weight:bold;
    font-size:18px;
}

.navbar a:hover{
    color:pink;
}

/* Heading */
h1{
    text-align:center;
    color:#b30059;
    margin-top:30px;
    font-size:42px;
}

/* Add Photo Button */
.add-btn{
    display:block;
    margin:20px auto;
    background:#ff69b4;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:25px;
    font-size:18px;
    cursor:pointer;
}

.add-btn:hover{
    background:#ff1493;
}

/* Upload Form */
.upload-box{
    display:none;
    background:white;
    width:300px;
    margin:0 auto 30px;
    padding:20px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    text-align:center;
}

.upload-box input{
    width:100%;
    margin-bottom:12px;
    padding:8px;
    border-radius:8px;
    border:1px solid #ccc;
}

.upload-box button{
    background:#ff69b4;
    color:white;
    border:none;
    padding:10px;
    width:100%;
    border-radius:20px;
    font-size:16px;
}

/* Gallery */
.gallery{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(230px,1fr));
    gap:25px;
    padding:30px;
}

/* Photo Card */
.card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.card .content{
    padding:12px;
    text-align:center;
}

.card p{
    font-weight:bold;
    color:#b30059;
}

.card small{
    color:#555;
}

.card a{
    display:inline-block;
    margin-top:8px;
    color:red;
    text-decoration:none;
    font-weight:bold;
}

.card a:hover{
    text-decoration:underline;
}

/* Footer */
.footer{
    text-align:center;
    padding:15px;
    background:rgba(0,0,0,0.85);
    color:white;
}
</style>
</head>

<body>

<!-- Navbar -->
<div class="navbar">
    <a href="web.php">Home</a>
    <a href="woofi.html">About</a>
    <a href="more.html">Contact</a>
</div>

<h1>🌸 Sweet Memora 🌸</h1>

<!-- Add Photo Button -->
<button class="add-btn" onclick="toggleForm()">➕ Add Photo</button>

<!-- Upload Form -->
<div class="upload-box" id="uploadForm">
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="photo" required>
        <input type="text" name="caption" placeholder="Write a caption">
        <button type="submit">Upload Memory</button>
    </form>
</div>

<!-- Gallery -->
<div class="gallery">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card">
        <img src="uploads/<?php echo $row['photo']; ?>">
        <div class="content">
            <p><?php echo $row['caption']; ?></p>
            <small><?php echo date("d M Y", strtotime($row['upload_date'])); ?></small><br>
            <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </div>
    </div>
<?php } ?>
</div>

<div class="footer">
    © 2025 Sweet Memora | Your memories bloom here 💖
</div>

<script>
function toggleForm(){
    var f = document.getElementById("uploadForm");
    f.style.display = (f.style.display === "none") ? "block" : "none";
}
</script>

</body>
</html>
