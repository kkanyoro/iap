<?php
// CONFIGURATION
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "blog_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Allows us to append AND for every filter we add without worrying about if it's the first condition.
$where_clause = "WHERE 1=1";

// Check if Author is selected
if (isset($_GET['author_id']) && $_GET['author_id'] != '') {
    $author_id = $_GET['author_id'];
    $where_clause .= " AND p.author_id = $author_id";
}

// Check if Category is selected
if (isset($_GET['category']) && $_GET['category'] != '') {
    $category = $_GET['category'];
    $where_clause .= " AND p.category = '$category'";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog with Filters</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .filter-box { background: #fff; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ccc;}
        .post-container { background: white; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; }
        select, button { padding: 8px; margin-right: 10px; }
    </style>
</head>
<body>

    <h1>Blog Posts</h1>

    <div class="filter-box">
        <form method="get">
            <strong>Filter By:</strong>
            
            <select name="author_id">
                <option value="">All Authors</option>
                <?php
                // Fetch authors for the dropdown
                $auth_sql = "SELECT * FROM authors";
                $auth_result = $conn->query($auth_sql);
                while($row = $auth_result->fetch_assoc()) {
                    // Check if this option was previously selected to keep it sticky
                    $selected = (isset($_GET['author_id']) && $_GET['author_id'] == $row['author_id']) ? 'selected' : '';
                    echo "<option value='" . $row['author_id'] . "' $selected>" . $row['username'] . "</option>";
                }
                ?>
            </select>

            <select name="category">
                <option value="">All Categories</option>
                <?php
                // Fetch unique categories for the dropdown
                $cat_sql = "SELECT DISTINCT category FROM posts";
                $cat_result = $conn->query($cat_sql);
                while($row = $cat_result->fetch_assoc()) {
                    $selected = (isset($_GET['category']) && $_GET['category'] == $row['category']) ? 'selected' : '';
                    echo "<option value='" . $row['category'] . "' $selected>" . $row['category'] . "</option>";
                }
                ?>
            </select>

            <button type="submit">Apply Filter</button>
            <a href="blog_filter.php"><button type="button">Reset</button></a>
        </form>
    </div>

    <?php
    $sql_posts = "SELECT p.title, p.content, p.category, p.published_at, a.username 
                  FROM posts p 
                  JOIN authors a ON p.author_id = a.author_id 
                  $where_clause 
                  ORDER BY p.published_at DESC";
    
    $result_posts = $conn->query($sql_posts);

    if ($result_posts->num_rows > 0) {
        while($post = $result_posts->fetch_assoc()) {
            echo "<div class='post-container'>";
            echo "<h2>" . $post['title'] . " <small style='font-size:0.5em; background:#eee; padding:3px;'>(" . $post['category'] . ")</small></h2>";
            echo "<p>By: <b>" . $post['username'] . "</b></p>";
            echo "<p>" . $post['content'] . "</p>";
            echo "</div>";
        }
    } else {
        echo "<p>No posts found matching your criteria.</p>";
    }
    $conn->close();
    ?>

</body>
</html>