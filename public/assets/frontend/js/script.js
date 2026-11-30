// Example: Adding an event listener to handle selection changes
const selectElement = document.getElementById('category-select');

selectElement.addEventListener('change', (event) => {
  const selectedValue = event.target.value;
  console.log('Selected value:', selectedValue);
  // You can redirect the user to a specific page based on the selected value
});