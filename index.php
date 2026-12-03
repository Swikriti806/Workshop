<<<<<<< HEAD
<?php
require_once 'functions.php';

$featuredCourses = [
	[
		"title" => "Learn PHP Basics",
		"description" => "PHP has been the backbone of most of the sites in the internet. Learn PHP to master web development.",
		"image" => "images/php.jpg",
		"alt" => "Diagram explaining what PHP is",
		"category" => ["Name" => "Programming", "Level" => "Beginner", "Length" => "6 weeks"]
	],
	[
		"title" => "HTML Fundamentals",
		"description" => "HTML is the skeleton of every website. Learn tags, links, lists and semantic structure.",
		"image" => "images/html.jpg",
		"alt" => "HTML code shown on a laptop screen",
		"category" => ["Name" => "Web", "Level" => "Beginner", "Length" => "4 weeks"]
	],
	[
		"title" => "CSS Styling and Layout",
		"description" => "Make your pages beautiful and responsive with Flexbox, Grid and media queries.",
		"image" => "images/css.png",
		"alt" => "CSS code shown on a laptop screen",
		"category" => ["Name" => "Web", "Level" => "Beginner", "Length" => "5 weeks"]
	],
	[
		"title" => "JavaScript Essentials",
		"description" => "Add interaction to your pages with variables, functions, events and the DOM.",
		"image" => "images/js.jpg",
		"alt" => "JavaScript code shown on a laptop screen",
		"category" => ["Name" => "Programming", "Level" => "Intermediate", "Length" => "4 weeks"]
	],
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

=======
>>>>>>> 42322e188292a85b766d9212a98e80a122ee2b21
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SP Learning Platform</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<<<<<<< HEAD
	<header>
		<a class="logo" href="#home">SP Learning Platform</a>

=======
	<?require_once "data.php"?>

	<header>
		<a class="logo" href="#home">SP Learning Platform</a>
		
>>>>>>> 42322e188292a85b766d9212a98e80a122ee2b21
		<nav>
			<ul class="nav-bar">
				<li class="nav-item"><a href="#home">Home</a></li>
				<li class="nav-item"><a href="#courses">Courses</a></li>
				<li class="nav-item"><a href="#videos">Videos</a></li>
				<li class="nav-item"><a href="#audio">Audio</a></li>
				<li class="nav-item"><a href="#resources">Resources</a></li>
				<li class="nav-item"><a href="#contact">Contact</a></li>
			</ul>
		</nav>
	</header>

	<div class="layout">

		<main>

			<section id="home" class="hero">
				<p class="hero-label">Free resources for students</p>
				<h2>Study smarter, not <span>harder.</span></h2>
				<p>Notes, videos and podcasts for your modules, all in one place.</p>
				<div class="hero-buttons">
					<a href="#courses" class="btn-main">Browse courses</a>
					<a href="#videos" class="btn-line">Watch a lesson</a>
				</div>
			</section>

			<section id="subjects">
				<h2>Popular Subjects</h2>
				<ul class="subjects">
					<li><a href="#courses">HTML</a></li>
					<li><a href="#courses">CSS</a></li>
					<li><a href="#courses">PHP</a></li>
					<li><a href="#courses">JavaScript</a></li>
					<li><a href="#courses">Python</a></li>
					<li><a href="#courses">SQL</a></li>
					<li><a href="#courses">Maths</a></li>
					<li><a href="#courses">English</a></li>
				</ul>
			</section>

<<<<<<< HEAD
			<!-- All courses -->
			<section id="courses" class="card-grid">
				<h2>Courses to Browse</h2>
				<p class="intro">Start with one of these courses. Each one has notes and exercises.</p>

				<?php foreach ($featuredCourses as $course): ?>
				<article>
					<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
					<span class="tag"><?= $course["category"]["Name"] ?></span>
					<h3><?= $course["title"] ?></h3>
					<p><?= $course["description"] ?></p>
					<p class="meta">
						<span>Level: <?= $course["category"]["Level"] ?></span>
						<span>Length: <?= formatDuration((int) $course["category"]["Length"]) ?></span>
					</p>
					<a class="card-link" href="#">View course</a>
				</article>
				<?php endforeach; ?>
			</section>

			<!-- Task 3.1: array_filter via getCoursesByLevel() -->
			<section id="beginner-courses" class="card-grid">
				<h2>Beginner Courses</h2>
				<p class="intro">New to programming? Start here.</p>

				<?php foreach ($beginnerCourses as $course): ?>
				<article>
					<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
					<span class="tag"><?= $course["category"]["Name"] ?></span>
					<h3><?= $course["title"] ?></h3>
					<p><?= $course["description"] ?></p>
					<p class="meta">
						<span>Level: <?= $course["category"]["Level"] ?></span>
						<span>Length: <?= formatDuration((int) $course["category"]["Length"]) ?></span>
					</p>
					<a class="card-link" href="#">View course</a>
				</article>
				<?php endforeach; ?>
			</section>

			<!-- Task 3.2: array_map via getCourseSummaries() -->
			<section id="glance">
				<h2>Course at a glance</h2>
				<ul class="glance-list">
					<?php foreach ($courseSummaries as $summary): ?>
					<li><?= $summary ?></li>
					<?php endforeach; ?>
				</ul>

				<!-- Task 3.3: array_reduce via getTotalWeeks() -->
				<p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
=======
			<section id="courses">
				<h2>Courses to Browse</h2>
				<p class="intro">Start with one of these courses. Each one has notes and exercises.</p>

				<? foreach ($courses as $course):?>
				<article>
					<img src='<?=$course ["image"] ?>' alt='<?=$course["altText"]?>'
					/>
					<span class="tag">Programming</span>
					<h3><?=$course["title"]?></h3>
					<p><?=$course["description"]?></p>
					<p class="meta"><span>Level: Beginner</span><span>Length: 6 weeks</span></p>
					<a class="card-link" href="#">View course</a>
				</article>
				<?endforeach;?>
>>>>>>> 42322e188292a85b766d9212a98e80a122ee2b21
			</section>

			<section id="videos">
				<h2>Video Lesson</h2>
				<p>Watch this short lesson to get started.</p>
				<video controls poster="images/php.jpg">
					<source src="videos/PHPlesson.mp4" type="video/mp4">
					Your browser does not support the video tag.
				</video>
			</section>

			<section id="audio">
				<h2>Study Tips Podcast</h2>
				<p>Listen to quick tips to help you study better.</p>
				<audio controls>
					<source src="audios/PHPtips.mp3" type="audio/mpeg">
					Your browser does not support the audio tag.
				</audio>
			</section>

			<section id="resources">
				<h2>Study Materials</h2>

				<div class="resource-box">
					<figure>
						<img src="images/study.jpg" alt="Student studying at a desk with a laptop and notebook">
						<figcaption>A tidy desk helps you focus before each study session.</figcaption>
					</figure>

					<ul class="resource-list">
						<li><a href="#">Notes library</a></li>
						<li><a href="#">Past papers</a></li>
						<li><a href="#">Cheat sheets</a></li>
						<li><a href="#">Study planner</a></li>
					</ul>
				</div>
			</section>

		</main>

		<aside>
			<h2>Study Corner</h2>

			<h3>Study tips</h3>
			<ol>
				<li>Study in short sessions of 25 minutes.</li>
				<li>Rewrite notes in your own words.</li>
				<li>Test yourself before you reread.</li>
			</ol>

			<h3>Upcoming deadlines</h3>
			<ul>
				<li>Week 2: HTML quiz</li>
				<li>Week 4: CSS layout exercise</li>
				<li>Week 8: Mid-term project</li>
			</ul>

			<h3>Useful links</h3>
			<ul>
				<li><a href="https://www.w3schools.com/css">W3Schools CSS</a></li>
				<li><a href="https://flexboxfroggy.com/">Flexbox Froggy</a></li>
				<li><a href="https://cssgridgarden.com/">CSS Grid Garden</a></li>
			</ul>
		</aside>

	</div>

	<footer id="contact">
		<div>
			<h3>SP Learning Platform</h3>
			<p>Free learning resources for students.</p>
		</div>

		<div>
			<h3>Contact</h3>
			<p>Herald College Kathmandu</p>
			<p>learningplatform@gmail.com</p>
		</div>

		<div>
			<h3>Explore</h3>
			<ul>
				<li><a href="#courses">Courses</a></li>
				<li><a href="#resources">Resources</a></li>
				<li><a href="#videos">Videos</a></li>
			</ul>
		</div>

		<p class="copyright">2026 SP Learning Platform.</p>
	</footer>
<<<<<<< HEAD

</body>
</html>
=======
?>
</body>
</html>
>>>>>>> 42322e188292a85b766d9212a98e80a122ee2b21
