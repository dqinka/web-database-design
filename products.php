
<?php
require_once "connect.php";

// Get the filters selected by the customer
$category = $_GET['category'] ?? 'all';
$size = $_GET['size'] ?? 'all';
$colour = $_GET['colour'] ?? 'all';
$search = trim($_GET['search'] ?? '');

// Convert category selection into its database ID
$category_id = ($category == 'all') ? 0 : (int)$category;

// SQL query to retrieve products matching the filters
$sql = "SELECT p.*, c.category_name
        FROM products p
        JOIN categories c ON p.category_id = c.category_id
        WHERE (? = 0 OR p.category_id = ?)
        AND (? = 'all' OR EXISTS (
            SELECT 1 FROM product_variants pv
            WHERE pv.product_id = p.product_id
            AND pv.size = ?
        ))
                AND (? = 'all' OR EXISTS (
            SELECT 1 FROM product_variants pv
            WHERE pv.product_id = p.product_id
            AND LOWER(pv.colour) = LOWER(?)
        ))
        AND (? = '' OR p.product_name LIKE ?)
        ORDER BY p.product_id";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    exit("Sorry, we couldn't load the products right now. Please try again later.");
}

// Pass the selected filters safely into the query
$search_term = "%" . $search . "%";


mysqli_stmt_bind_param(
    $stmt,
    "iissssss",
    $category_id,
    $category_id,
    $size,
    $size,
    $colour,
    $colour,
    $search,
    $search_term
);


// Execute the query
if (!mysqli_stmt_execute($stmt)) {
    exit("Sorry, we couldn't retrieve the products right now. Please try again later.");
}

$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    exit("Sorry, we couldn't display the products right now. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Page</title>

    <link rel="stylesheet" href="css/navigator.css">
    <link rel="stylesheet" href="css/products.css">
    <link rel="stylesheet" href="css/footer.css">
</head>

<body>

<!-- Navigation bar -->
<nav>
    <img src="images/UniquelyULogo (1).png" alt="Brand Logo" width="120px" height="100px" style="margin-top: 10px;">

    <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="products.php">Products</a></li>
        <li><a href="faq.html">FAQ</a></li>
        <li><a href="contact.html">Contact Us</a></li>
    </ul>
<form class="search-box" method="GET" action="products.php">

    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
    <input type="hidden" name="size" value="<?php echo htmlspecialchars($size); ?>">
    <input type="hidden" name="colour" value="<?php echo htmlspecialchars($colour); ?>">

    <input
        type="search"
        name="search"
        placeholder="Search..."
        aria-label="Search products"
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit">
        <img src="images/Search-Icon.png" alt="Search">
    </button>

</form>
</nav>

<h1>Our Clothing Collection</h1>
<p>Explore our latest clothing styles!</p>
<h2>Shop Our Products</h2>

<!-- Product filters -->
<form class="product-filters" method="GET" action="products.php">
<input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">

    <h3>Filter Products</h3>

    <label for="category">Clothing Type:</label>
    <select id="category" name="category">
        <option value="all">All Clothing</option>
        <option value="1" <?php if ($category == '1') echo 'selected'; ?>>Dresses</option>
        <option value="2" <?php if ($category == '2') echo 'selected'; ?>>Tops</option>
        <option value="3" <?php if ($category == '3') echo 'selected'; ?>>Jeans</option>
    </select>

    <label for="filter-size">Size:</label>
    <select id="filter-size" name="size">
        <option value="all">All Sizes</option>
        <option value="S" <?php if ($size == 'S') echo 'selected'; ?>>Small</option>
        <option value="M" <?php if ($size == 'M') echo 'selected'; ?>>Medium</option>
        <option value="L" <?php if ($size == 'L') echo 'selected'; ?>>Large</option>
        <option value="XL" <?php if ($size == 'XL') echo 'selected'; ?>>XL</option>
        <option value="14" <?php if ($size == '14') echo 'selected'; ?>>14</option>
        <option value="16" <?php if ($size == '16') echo 'selected'; ?>>16</option>
        <option value="18" <?php if ($size == '18') echo 'selected'; ?>>18</option>
    </select>

    <label for="colour">Colour:</label>
    <select id="colour" name="colour">
        <option value="all">All Colours</option>
        <option value="Black" <?php if ($colour == 'Black') echo 'selected'; ?>>Black</option>
        <option value="White" <?php if ($colour == 'White') echo 'selected'; ?>>White</option>
        <option value="Pink" <?php if ($colour == 'Pink') echo 'selected'; ?>>Pink</option>
        <option value="Blue" <?php if ($colour == 'Blue') echo 'selected'; ?>>Blue</option>
    </select>

    <button type="submit">Apply Filters</button>
    <a href="products.php">Clear Filters</a>

</form>

<!-- Display products retrieved from the database -->

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($product = mysqli_fetch_assoc($result)): ?>

        <?php
        // Retrieve sizes, colours and stock for this product
        $variant_sql = "SELECT size, colour, stock_qty
                        FROM product_variants
                        WHERE product_id = ?
                        ORDER BY variant_id";

       
$variant_stmt = mysqli_prepare($conn, $variant_sql);

if (!$variant_stmt) {
    exit("Sorry, we couldn't load the product details right now. Please try again later.");
}

mysqli_stmt_bind_param(
    $variant_stmt,
    "i",
    $product['product_id']
);

if (!mysqli_stmt_execute($variant_stmt)) {
    exit("Sorry, we couldn't load the product details right now. Please try again later.");
}

$variant_result = mysqli_stmt_get_result($variant_stmt);

if (!$variant_result) {
    exit("Sorry, we couldn't display the product details right now. Please try again later.");
}
        $sizes = [];
        $colours = [];

        while ($variant = mysqli_fetch_assoc($variant_result)) {
            $sizes[$variant['size']] = $variant['stock_qty'];

            if (!in_array($variant['colour'], $colours)) {
                $colours[] = $variant['colour'];
            }
        }
        ?>

        <div class="product-card"
             data-category="<?php echo htmlspecialchars($product['category_name']); ?>"
             data-colour="<?php echo htmlspecialchars(implode(',', $colours)); ?>">

            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>

            <img
                src="<?php echo htmlspecialchars($product['image_url']); ?>"
                alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                width="200"
            >

            <p>
                Price: €<?php echo number_format($product['price'], 2); ?>
            </p>

            <label>Select Size:</label>

            <select>
                <?php foreach ($sizes as $available_size => $stock): ?>
                    <option value="<?php echo htmlspecialchars($available_size); ?>">
                        <?php echo htmlspecialchars($available_size); ?>
                        (<?php echo (int)$stock; ?> in stock)
                    </option>
                <?php endforeach; ?>
            </select>

            <p>
                Colour: <?php echo htmlspecialchars(implode(', ', $colours)); ?>
            </p>

        </div>

        <hr>

        <?php mysqli_stmt_close($variant_stmt); ?>

    <?php endwhile; ?>

<?php else: ?>

    <p>No products found matching your filters.</p>

<?php endif; ?>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
