<?php
$title  = "The Journey";
$author = "by Khenert Catayao";

// ================= Pages with string manipulations =================
// String manipulations used: 
// 1. ucfirst, 2. strtoupper, 3. strtolower, 4. ucwords, 5. str_replace, 
// 6. substr, 7. trim, 8. str_repeat, 9. explode, 10. implode, 11. strrev, 12. addslashes, 13. wordwrap

// Page 0
$p0 = ucfirst("in the quiet hours before dawn, khenert gazed at the city lights,");
$p0 .= " " . strtoupper("dreaming of a world full of possibilities and adventures yet to come.");
$p0 .= " " . strtolower("EVERY HEARTBEAT CARRIED HOPE, EVERY BREATH CARRIED AMBITION.");
$p0 = str_replace("Khenert", "K.", $p0);
$p0 = trim($p0);

// Page 1
$p1 = ucwords("but the path was never easy. challenges rose like mountains,");
$p1 .= " " . substr("doubts whispered like shadows, and every failure felt heavier than the last.", 0, 50) . "...";
$p1 .= " " . str_repeat("Yet K. refused. ", 1);

// Page 2
$p2 = "with each step forward, the world tested patience and courage,";
$words = explode(" ", $p2);
$words[0] = strtoupper($words[0]);
$p2 = implode(" ", $words);
$p2 .= " " . strrev("elcatsbo yna naht rethgirb denrub smaerd fo erif ehT"); // reversed manually

// Page 3
$p3 = addslashes("Along the journey, unexpected allies appeared, offering wisdom, laughter, and strength when it was needed most.");
$p3 .= " Hope could be shared.";

// Page 4
$p4 = ucfirst("there were moments of doubt and nights of quiet struggle,");
$p4 .= " Every challenge became a lesson, every obstacle a stepping stone.";

// Page 5
$p5 = ucwords("at last, standing atop the horizon of achievements and lessons,");
$p5 .= " K. saw not just the dreams reached, but the courage gained along the way.";
$p5 .= " " . wordwrap("And in that moment, the journey itself became the inspiration.", 20, "\n");

// Combine pages
$pages = array($p0, $p1, $p2, $p3, $p4, $p5);

// Meta info
$meta = array(
    'title'  => $title,
    'author' => $author,
    'count'  => count($pages),
);

// JSON encoding for JS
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
  <!-- Canvas removed since meteor/rain not needed -->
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
        </div>

        <audio id="bg-music" loop>
          <source src="아무것도 아니야(Nandemonaiya) - 너의 이름은(Kimi no na wa) OST  피아노 커버.mp3" type="audio/mpeg">
        </audio>
        <button class="secondary" id="toggle-music">🎵 Toggle Lofi</button>

        <div id="end-options" style="display:none; margin-top:15px;">
          <button onclick="window.location.href='storybook2.php'" class="btn">Next Story</button>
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
