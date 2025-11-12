function goToDefinition(symptomId) {
  window.location.href = `SymptomDefinitions.php?symptom=${symptomId}`;
}

window.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search);
  const symptomId = urlParams.get("symptom");

  if (symptomId) {
    // Hide all symptom divs first
    document.querySelectorAll(".symptom").forEach(div => {
      div.style.display = "none";
    });

    // Show only the selected one
    const target = document.getElementById(symptomId);
    if (target) {
      target.style.display = "block";
      target.scrollIntoView({ behavior: "smooth" });
    }
  }
});