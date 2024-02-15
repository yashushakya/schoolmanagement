<?php include 'header.php'; ?>


	<div class="slideshow-container">

  <!-- Full-width images with number and caption text -->
  <div class="mySlides fade">
    <div class="numbertext">1 / 3</div>
    <img class="slider_image" src="images/joom.png">
    
  </div>

  <div class="mySlides fade">
    <div class="numbertext">2 / 3</div>
    <img class="slider_image" src="images/events.jpg">
   
  </div>

  <div class="mySlides fade">
    <div class="numbertext">3 / 3</div>
    <img class="slider_image" src="images/activities.jpg">
    
  </div>

  <!-- Next and previous buttons -->
  <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
  <a class="next" onclick="plusSlides(1)">&#10095;</a>
</div>
<br>

<!-- The dots/circles -->
<div style="text-align:center">
  <span class="dot" onclick="currentSlide(1)"></span>
  <span class="dot" onclick="currentSlide(2)"></span>
  <span class="dot" onclick="currentSlide(3)"></span>
</div>
<script>
var slideIndex = 1;
showSlides(slideIndex);

// Next/previous controls
function plusSlides(n) {
  showSlides(slideIndex += n);
}

// Thumbnail image controls
function currentSlide(n) {
  showSlides(slideIndex = n);
}

function showSlides(n) {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  if (n > slides.length) {slideIndex = 1}
  if (n < 1) {slideIndex = slides.length}
  for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
  }
  for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";
  dots[slideIndex-1].className += " active";
}
</script>
<!-- 	<div class="row">
		<div class="col-md-6">
			<img src="images/camp.jpg">
			<figcaption class="caption"><a class="link" href="#">Campus</a></figcaption>
		</div>
		<div class="col-md-6">
			<img src="images/activities.jpg">
			<figcaption class="caption"><a class="link" href="#">Activities</a></figcaption>
		</div>
	</div>
	<div class="row">
		<div class="col-md-6">
			<img src="images/events.jpg">
			<figcaption class="caption"><a class="link" href="#">Events</a></figcaption>
		</div>
	</div> -->
<div class="back_image">
	<div class="col-md-12">
		<div class="para">
		<h1 class="para_top"><span class="para_head">Introduction</span><br>
This school was established by the Congregation of Franciscan Clarist sisters in 1970 and managed bythe Franciscan Clarist M.P. Educational Societyto caterthe Education needs of the children of Vidisha and surrounding localities. The School aims at the training of integrated personality of the students to fulfil the noble role in life</h1>
		</div>
		<div class="para">
		<h1 class="para_below">
			<span class="para_head">School Motto</span><br>The 
Education is a life-long process. Your child began his/her education long before you decided that Trinity is a school 'good-enough' for him/herself. He/She is educated by all the forces, good and evil, that act on</h1>
		</div>
		<div class="para">
		<h1 class="para_top">
			<span class="para_head">Vision-Mission</span><br>

Our mission is to develop excellence in academics to focus on Physical, Cultural and Personality Development of a child for his/her holistic development.</h1>
		</div>
		<div class="para">
		<h1 class="para_below">
			<span class="para_head">Goal</span><br>
To encourage positive thinking, constructive words and creative action. To promote physical, emotional and wholesome community relationship. To create feeling of oneness and unity in the diverse linguistic, religious.</h1>
		</div>
</div>
<hr>
</div>

	
	<?php include 'footer.php'; ?>
