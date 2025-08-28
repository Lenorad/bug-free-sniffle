<?php
include("connection.php");
$data = "INSERT INTO blogs(title, image, description, date, creator) VALUES('blog title goes here ...', 'blog-6.jpg', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed minus, iusto quasi laboriosam voluptatibus at esse maxime quod quae mollitia molestiae magnam aperiam aspernatur eius obcaecati enim eveniet quis fugit!', '21st may, 2023', 'creator')";
$connection->query($data);
?>