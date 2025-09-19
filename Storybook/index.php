<?php
$title = "Khenert's Adventures";

$stories = [
  [
    "title" => "The Journey",
    "author" => "Khenert Catayao",
    "file" => "storybook.php"
  ],
  [
    "title" => "Khenert’s Journey: Guided by Faith",
    "author" => "Khenert Catayao",
    "file" => "storybook2.php"
  ],
  // Coming soon placeholders
  [
    "title" => "More stories coming soon",
    "author" => "",
    "file" => "#"
  ],
  [
    "title" => "More stories coming soon",
    "author" => "",
    "file" => "#"
  ]
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $title; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="storybook.css">
</head>
<body>
  <canvas id="rain"></canvas>

  <div class="wrap">
    <div class="storybook landing">
      <div class="page">
        <h1><?php echo $title; ?></h1>
        <div class="author">Choose a story to begin your adventure</div>

        <!-- Grid Layout -->
        <div class="story-list" style="display:grid; grid-template-columns:repeat(2,1fr); gap:1rem; margin-top:1.5rem;">
          <?php foreach ($stories as $story): ?>
            <a href="<?php echo $story['file']; ?>" class="story-card" 
               <?php if($story['file'] == '#') echo 'style="pointer-events:none; opacity:0.7;"'; ?>>
              <div class="title"><?php echo htmlspecialchars($story['title']); ?></div>
              <?php if($story['author']): ?>
                <div class="author">by <?php echo htmlspecialchars($story['author']); ?></div>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>

      </div>
    </div>
  </div>

  <script src="storybook.js"></script>
</body>
</html>
