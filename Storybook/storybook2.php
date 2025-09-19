<?php
$title  = "Khenert's Journey: Guided by Faith";
$author = "by Khenert Catayao";

// Pages
$p0 = "Having faced trials and celebrated victories, Khenert stepped forward";
$p0 .= " into the vast unknown with a heart full of faith and dreams inspired by God.";
$p0 .= " The horizon glowed with divine possibilities.";

$p1 = "Challenges arose: doubts, setbacks, and moments of fear.";
$p1 .= " Yet Khenert remembered the promise that God never abandons those who seek Him.";
$p1 .= " Strength came from prayer and trust in His plan.";

$p2 = "In a quiet moment of reflection, Khenert felt the presence of God.";
$p2 .= " A warmth filled the soul, peace replaced anxiety, and clarity replaced confusion.";
$p2 .= " God’s guidance became the compass for every choice.";

$p3 = "With faith, obstacles no longer seemed insurmountable.";
$p3 .= " Every challenge became a lesson, every struggle an opportunity to grow closer to God.";
$p3 .= " Khenert’s dreams were now intertwined with purpose and divine will.";

$p4 = "Encouragement came from scripture, prayer, and the support of fellow believers.";
$p4 .= " Khenert realized that perseverance, patience, and trust were gifts from above.";
$p4 .= " Every step forward was guided by His hand.";

$p5 = "Standing at the edge of new horizons, Khenert understood:";
$p5 .= " God’s love and guidance had carried through every hardship,";
$p5 .= " transforming trials into triumphs, and dreams into reality.";
$p5 .= " With faith, every path forward shone with hope.";

$pages = array($p0, $p1, $p2, $p3, $p4, $p5);

$meta = array(
    'title'  => $title,
    'author' => $author,
    'count'  => count($pages),
);

$pages_json = json_encode($pages, JSON_UNESCAPED_UNICODE);
$meta_json  = json_encode($meta, JSON_UNESCAPED_UNICODE);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($title); ?> — Storybook</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="storybook.css">
</head>
<body>
  <canvas id="rain"></canvas>

  <div class="wrap">
    <div class="storybook" role="main">
      <div class="page" id="page">
        <h1 id="title"><?php echo htmlspecialchars($title); ?></h1>
        <div class="author"><?php echo htmlspecialchars($author); ?></div>
        <div class="text" id="text">Loading story…</div>
      </div>

      <aside class="controls">
        <div class="meta">
          <strong><?php echo htmlspecialchars($title); ?></strong>
          <div class="small">by <?php echo htmlspecialchars($author); ?></div>
        </div>

        <div class="progress"><i id="prog"></i></div>

        <div class="page-number">
          Page <span id="cur">1</span> / <span id="total"><?php echo count($pages); ?></span>
        </div>

        <div class="nav">
          <button class="btn" id="prev">Prev</button>
          <button class="btn" id="next">Next</button>
        </div>

        <div class="extra">
          <button class="secondary" id="restart">Restart</button>
          <button class="secondary" id="toggle-animate">Toggle Type</button>
          <button class="secondary" id="play-voice">🔊 Play</button>
          <button class="secondary" id="pause-voice">⏸ Pause</button>
          <button class="secondary" id="stop-voice">⏹ Stop</button>
          <button class="secondary" id="auto-next">▶ Auto-Next</button>
          <!-- Lofi Music inside controls -->
          <audio id="bg-music" loop>
            <source src="lofi.mp3" type="audio/mpeg">
          </audio>
          <button class="secondary" id="toggle-music">🎵 Toggle Music</button>
        </div>

        <div id="end-options" style="display:none; margin-top:15px;">
          <button onclick="window.location.href='index.php'" class="btn">Back to Landing</button>
        </div>
      </aside>
    </div>
  </div>

  <script>
    const pages = <?php echo $pages_json; ?>;
    const meta  = <?php echo $meta_json; ?>;
  </script>
  <script src="storybook.js"></script>
</body>
</html>
