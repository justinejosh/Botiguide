// Handles button clicks on Medicine.html
function goToMedicineDefinition(medicineId) {
  // Redirect to MedDefinitions.html and include the medicine ID in the URL
  window.location.href = `MedDefinitions.html?medicine=${medicineId}`;
}

// Handles medicine display on MedDefinitions.html
window.addEventListener("DOMContentLoaded", function () {
  const urlParams = new URLSearchParams(window.location.search);
  const medicineId = urlParams.get("medicine");

  if (medicineId) {
    // Hide all medicine sections first
    document.querySelectorAll(".medicine").forEach(div => {
      div.style.display = "none";
    });

    // Show only the selected one
    const target = document.getElementById(medicineId);
    if (target) {
      target.style.display = "block";
      target.scrollIntoView({ behavior: "smooth" });
    } else {
      console.warn("No matching medicine found for:", medicineId);
    }
  }
});
