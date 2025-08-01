// Ensure DOM is fully loaded before executing jQuery scripts.
$(function () {
  console.log("jQuery is ready!");

  // Trigger AJAX filter when species dropdown changes.
  $('#species').on('change', function () {
    const filter = 'species';
    const value = $(this).val();
    console.log("Filtering pets by: " + value);

    // Send the selected filter and value to the backend.
    $.post('../ajax/filter_pets.php', { filter: filter, value: value }, function (data) {
      try {
        const pets = JSON.parse(data);
        let html = '';

        // Build HTML for each filtered pet card.
        pets.forEach(pet => {
          html += `
            <div class='pet-card'>
              <h3>${pet.name}</h3>
              <p>Species: ${pet.species}</p>
              <p>Breed: ${pet.breed}</p>
              <p>Age: ${pet.age}</p>
              <p>Status: ${pet.adoption_status}</p>
            </div>`;
        });

        // Replace existing pet list with filtered results.
        $('#pet-list').html(html);
      } catch (e) {
        console.error("Error parsing JSON: ", e);
        console.error("Data received: ", data);
      }
    });
  });
});

// Slideshow script with auto-looping and dot navigation.
$(document).ready(function () {
  let slideIndex = 0;
  showSlides(slideIndex); // Display the first slide on load.

  // Show the next or previous slide.
  function plusSlides(n) {
    showSlides(slideIndex += n);
  }

  // Show slide based on clicked dot.
  function currentSlide(n) {
    showSlides(slideIndex = n - 1);
  }

  // Handle showing slides and updating dot states.
  function showSlides(n) {
    const slides = document.querySelectorAll(".slide");
    const dots = document.querySelectorAll(".dot");

    // Loop back to first/last slide if index is out of bounds.
    if (n >= slides.length) slideIndex = 0;
    if (n < 0) slideIndex = slides.length - 1;

    // Hide all slides.
    slides.forEach(slide => slide.style.display = "none");

    // Remove "active" class from all dots.
    dots.forEach(dot => dot.classList.remove("active"));

    // Display the current slide and activate the matching dot.
    slides[slideIndex].style.display = "block";
    dots[slideIndex].classList.add("active");
  }

  // Automatically switch slides every 3 seconds.
  setInterval(() => {
    plusSlides(1);
  }, 3000);

  // Handle dot click to jump to specific slide.
  $(".dot").click(function () {
    const index = $(this).index();
    currentSlide(index + 1);
  });
});
