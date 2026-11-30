const lines = document.querySelector("#lines");
const catalog = document.querySelector("#catalog");
let nextIndex =
  Math.max(
    -1,
    ...Array.from(
      lines.querySelectorAll('[data-field="description"]'),
      (input) => Number(input.name.match(/\d+/)[0]),
    ),
  ) + 1;

function addLine(description = "", price = "0.00") {
  if (lines.children.length >= 50) return;
  const row = lines.firstElementChild.cloneNode(true);
  const values = { description, quantity: "1", price };
  for (const input of row.querySelectorAll("[data-field]")) {
    const field = input.dataset.field;
    input.name = `items[${nextIndex}][${field}]`;
    input.value = values[field];
  }
  nextIndex++;
  lines.append(row);
}

document.querySelector("#add-line").addEventListener("click", () => addLine());
lines.addEventListener("click", (event) => {
  if (event.target.matches(".remove") && lines.children.length > 1) {
    event.target.closest(".line").remove();
  }
});
catalog.addEventListener("change", () => {
  const item = catalog.selectedOptions[0];
  if (item.dataset.name) addLine(item.dataset.name, item.dataset.price);
  catalog.selectedIndex = 0;
});
