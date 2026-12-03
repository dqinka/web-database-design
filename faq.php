<?php

require_once 'connect.php';

mysqli_report(MYSQLI_REPORT_OFF);

function escapeHtml($value) {
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Read the selected topic from the URL
$selectedTopic = filter_input(
    INPUT_GET,
    'topic',
    FILTER_VALIDATE_INT
);

// Invalid or missing values show all FAQs
if ($selectedTopic === false ||
    $selectedTopic === null ||
    $selectedTopic < 1) {

    $selectedTopic = null;

}

// Retrieve all FAQ categories
$categories = [];

$categorySql = "
    SELECT faq_category_id, topic_name
    FROM faq_categories
    ORDER BY topic_name ASC
";

$categoryResult = mysqli_query($conn, $categorySql);

if ($categoryResult) {

    while ($category = mysqli_fetch_assoc($categoryResult)) {
        $categories[] = $category;
    }

} else {

    error_log(mysqli_error($conn));

}

// Retrieve FAQs
$faqs = [];

if ($selectedTopic !== null) {

    // Only retrieve FAQs belonging to the selected topic
    $faqSql = "
        SELECT
            faq_categories.topic_name,
            faqs.question,
            faqs.answer
        FROM faqs
        INNER JOIN faq_categories
            ON faqs.faq_category_id =
               faq_categories.faq_category_id
        WHERE faqs.faq_category_id = ?
        ORDER BY
            faq_categories.topic_name ASC,
            faqs.question ASC
    ";

    $stmt = mysqli_prepare($conn, $faqSql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $selectedTopic
        );

        if (mysqli_stmt_execute($stmt)) {

            $faqResult = mysqli_stmt_get_result($stmt);

            if ($faqResult) {

                while ($faq = mysqli_fetch_assoc($faqResult)) {
                    $faqs[] = $faq;
                }

            } else {

                error_log(mysqli_stmt_error($stmt));

            }

        } else {

            error_log(mysqli_stmt_error($stmt));

        }

        mysqli_stmt_close($stmt);

    } else {

        error_log(mysqli_error($conn));

    }

} else {

    // Display all FAQs when no valid topic is selected
    $faqSql = "
        SELECT
            faq_categories.topic_name,
            faqs.question,
            faqs.answer
        FROM faqs
        INNER JOIN faq_categories
            ON faqs.faq_category_id =
               faq_categories.faq_category_id
        ORDER BY
            faq_categories.topic_name ASC,
            faqs.question ASC
    ";

    $faqResult = mysqli_query($conn, $faqSql);

    if ($faqResult) {

        while ($faq = mysqli_fetch_assoc($faqResult)) {
            $faqs[] = $faq;
        }

    } else {

        error_log(mysqli_error($conn));

    }

}

?>



<!DOCTYPE html>
<html leng="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewpoint" content="width=device-width, initial-scale=1.0">
        <title>Frequently Asked Questions Page</title>
        <link rel="stylesheet" href="css/navigator.css">
        <link rel="stylesheet" href="css/footer.css">
        <link rel="stylesheet" href="css/faq_page.css">
    </head>

    <body>
    <!-- navbar-->
     <nav>
        <img src="images/UniquelyULogo (1).png" alt="Brand Logo">
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.html">Contact Us</a></li>
        </ul>

        <form class="search-box">
            <input type="search" placeholder="Search..." aria-label="Search">
            <button type="submit">
                <img src="images/Search-Icon.png" alt="Search">
            </button>
        </form>
     </nav>

   <section class="intro">
        <h1>Frequently Asked Questions</h1>
        <p>Have a question? We're here to help!</p>
    </section>

    <div class="faq-filters">
        <a href="faq.php"
            class="faq-filter <?php echo ($selectedTopic === null) ? 'active' : ''; ?>">

                All Topics

        </a>

        <?php foreach ($categories as $category): ?>

            <a href="faq.php?topic=<?php echo (int) $category['faq_category_id']; ?>"
                class="faq-filter <?php echo ($selectedTopic == $category['faq_category_id']) ? 'active' : ''; ?>">

                    <?php echo escapeHtml($category['topic_name']); ?>

            </a>

        <?php endforeach; ?>

    </div>

    <main class="total-faq">
        <?php if (empty($faqs)): ?>

            <p>
                Sorry, there are currently no FAQs to display.
            </p>

        <?php else: ?>

            <?php
                $currentTopic = null;

                foreach ($faqs as $faq):

                    // Check whether the topic has changed
                    if ($currentTopic !== $faq['topic_name']):

                        // Close the previous topic section
                        if ($currentTopic !== null):
            ?>

                            </div>

            <?php
                        endif;

                        // Display the new topic heading
                        $currentTopic = $faq['topic_name'];
            ?>

                        <div class="subject">

                            <h2>
                                <?php echo escapeHtml($currentTopic); ?>
                            </h2>

            <?php endif; ?>

                    <div class="item">

                        <button class="question">

                            <?php echo escapeHtml($faq['question']); ?>

                            <span>+</span>

                        </button>

                        <div class="answer">

                            <?php echo escapeHtml($faq['answer']); ?>

                        </div>

                    </div>

            <?php endforeach; ?>

            </div>

        <?php endif; ?>
    </main>

    <script src="js/faq.js"></script>

      <footer class="site-footer">

    <div class="footer-content">
      <img src="images/UniquelyU (1).png" alt="Brand Logo" class="footer-logo" width="65px" height="55px">
      
      <div class="footer-icons">
        <a href="#">
          <img src="images/facebook_white.png" alt="Facebook">
        </a>
        <a href="#">
          <img src="images/instagram_white.png" alt="Instagram">
        </a>
        <a href="#">
          <img src="images/tiktok_white.png" alt="TikTok">
        </a>
      </div>

    </div>
    
    <p>&copy; 2026 UniquelyU. All rights reserved.</p>
  </footer>

    </body>
</html>