// Handles button clicks on symptoms.html
function goToDefinition(symptomId, category) {
  // Redirect to Definitions.html with both symptom and category in the URL
  window.location.href = `Definitions.html?symptom=${symptomId}&category=${category}`;
}

// Handles symptom display on definitions.html
window.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search);
  const symptomId = urlParams.get("symptom");
  const category = urlParams.get("category");

  // Step 1: Hide all symptom sections
  const allSymptoms = document.querySelectorAll(
    ".general-symptoms, .respiratory-symptoms, .digestive-symptoms, .muscle-pain-symptoms, .skin-symptoms, .mouth-symptoms"
  );
  allSymptoms.forEach(div => (div.style.display = "none"));

  // Step 2: Hide all category containers
  const allCategories = document.querySelectorAll(
    ".general, .respiratory, .digestive, .muscle-pain, .skin, .mouth"
  );
  allCategories.forEach(div => (div.style.display = "none"));

  // Step 3: If a category is found, show only that category
  if (category) {
    const categoryContainer = document.querySelector(`.${category}`);
    if (categoryContainer) categoryContainer.style.display = "block";
  }

  // Step 4: If a specific symptom is found, show only that symptom
  if (symptomId) {
    const selectedSymptom = document.getElementById(symptomId.toLowerCase());
    if (selectedSymptom) {
      selectedSymptom.style.display = "block";
      selectedSymptom.scrollIntoView({ behavior: "smooth" });
    } else {
      console.warn("No matching symptom found for:", symptomId);
    }
  }
});
