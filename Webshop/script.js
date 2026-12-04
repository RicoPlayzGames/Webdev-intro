const productCards = document.querySelectorAll(".store-item[data-price]");
const priceRange = document.querySelector("#price-range");
const priceValue = document.querySelector("#price-value");
const resultCount = document.querySelector("#result-count");
const noResults = document.querySelector("#no-results");
const clearFilters = document.querySelector("#clear-filters");

function getSelectedValues(name) {
    return Array.from(document.querySelectorAll(`input[name="${name}"]:checked`), (input) => input.value);
}

function updateProducts() {
    if (!priceRange) {
        return;
    }

    const selectedModelBrands = getSelectedValues("model-brand");
    const selectedCarBrands = getSelectedValues("car-brand");
    const maximumPrice = Number(priceRange.value);
    let visibleProducts = 0;

    productCards.forEach((product) => {
        const matchesModelBrand = selectedModelBrands.includes(product.dataset.modelBrand);
        const matchesCarBrand = selectedCarBrands.includes(product.dataset.carBrand);
        const matchesPrice = Number(product.dataset.price) <= maximumPrice;
        const isVisible = matchesModelBrand && matchesCarBrand && matchesPrice;

        product.hidden = !isVisible;
        if (isVisible) {
            visibleProducts += 1;
        }
    });

    if (priceValue) {
        priceValue.textContent = maximumPrice.toLocaleString("en-US");
    }
    if (resultCount) {
        resultCount.textContent = visibleProducts;
    }
    if (noResults) {
        noResults.hidden = visibleProducts !== 0;
    }
}

document.querySelectorAll('.store-filters input[type="checkbox"]').forEach((input) => {
    input.addEventListener("change", updateProducts);
});

priceRange?.addEventListener("input", updateProducts);

clearFilters?.addEventListener("click", () => {
    document.querySelectorAll('.store-filters input[type="checkbox"]').forEach((input) => {
        input.checked = true;
    });
    priceRange.value = priceRange.max;
    updateProducts();
});

document.querySelectorAll("[data-quantity]").forEach((button) => {
    button.addEventListener("click", () => {
        const quantityInput = button.parentElement.querySelector("input");
        const currentQuantity = Number(quantityInput.value);
        const maximumQuantity = Number(quantityInput.max) || 99;
        const nextQuantity = button.dataset.quantity === "plus"
            ? Math.min(maximumQuantity, currentQuantity + 1)
            : Math.max(1, currentQuantity - 1);
        quantityInput.value = nextQuantity;
    });
});

updateProducts();