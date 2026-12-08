<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Semantic HTML5 structure, CSS layouts, and responsive design principles.",
        "image" => "images/study1.jpg",
        "alt" => "Student studying web development on a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Study Skills & Exam Prep",
        "description" => "Practical techniques for organizing notes, pacing revision, and lab preparation.",
        "image" => "images/study2.jpg",
        "alt" => "Notebook and pen on a study desk",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Hosting & Version Control",
        "description" => "Track project changes with Git and deploy web projects to a server.",
        "image" => "images/study3.jpg",
        "alt" => "Computer network and server hardware",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "9 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Learning Resource Platform — Week 2</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>Student Learning Hub</h1>
    <p>Free Study Notes, Tutorials, and Multimedia Resources</p>
  </header>

  <nav>
    <a href="#courses">Courses</a>
    <a href="#beginner-courses">Beginner Courses</a>
    <a href="#glance">At a Glance</a>
    <a href="#multimedia">Multimedia</a>
    <a href="#notices">Notices</a>
  </nav>

  <div class="grid-container">
    <main>

      <section id="courses">
        <h2>Learning Courses</h2>
        <p>Browse structured subjects and weekly study guides.</p>

        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p><strong>Level:</strong> <?= $course["category"]["Level"] ?> | <strong>Duration:</strong> <?= formatDuration((int) $course["category"]["Length"]) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <p>Only courses with Beginner level appear here.</p>

        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <p><strong>Level:</strong> <?= $course["category"]["Level"] ?> | <strong>Duration:</strong> <?= formatDuration((int) $course["category"]["Length"]) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="multimedia">
        <h2>Multimedia Study Materials</h2>
        <p>Use diagrams, video tutorials, and study audio to support your revision.</p>

        <figure>
          <img src="images/study1.jpg" alt="Student studying web development on a laptop">
          <figcaption>Fig.1 - Visual study reference for web development practice.</figcaption>
        </figure>

        <div class="media-flex">
          <article class="media-item">
            <h3>Video Lesson</h3>
            <video controls>
              <source src="media/video.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </article>

          <article class="media-item">
            <h3>Study Audio</h3>
            <audio controls>
              <source src="media/audio.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
          </article>
        </div>
      </section>

    </main>

    <aside id="notices">
      <h2>Announcements</h2>
      <ul>
        <li><strong>Week 2 Workshop:</strong> Separating reusable functions into <code>functions.php</code>.</li>
        <li><strong>Local Preview:</strong> Run <code>php -S localhost:8000</code> in your workshop folder.</li>
      </ul>
    </aside>
  </div>

  <footer>
    <p>&copy; 2026 Student Learning Hub | Built with HTML, CSS &amp; PHP</p>
  </footer>

</body>
</html>