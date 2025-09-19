


document.addEventListener("DOMContentLoaded", () => {
    // Init previews
    setupImagePreview("mainImage", "main-image-box");
    setupImagePreview("thumbnailImage1", "thumb-box");
    setupImagePreview("thumbnailImage2", "thumb-box");
    setupImagePreview("thumbnailImage3", "thumb-box");


    initFeaturesSection();
    initSpecificationsSection();

    const saveBtn = document.getElementById("addProductBtn");

    saveBtn.addEventListener("click", (e) => {
        e.preventDefault();
        if (validateProductForm()) {

            alert("✅ Product validated and ready to be submitted!");
            // TODO: here you can actually submit the form using AJAX or form.submit()
            return;
        }
    });



});



function setupImagePreview(inputId, boxClass) {
    const input = document.getElementById(inputId);
    const box = document.querySelector(`label[for="${inputId}"]`);

    input.addEventListener("change", function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Check if preview img already exists
                let previewImg = box.querySelector(".preview-img");
                if (!previewImg) {
                    previewImg = document.createElement("img");
                    previewImg.classList.add("preview-img");
                    previewImg.style.maxWidth = "100%";
                    previewImg.style.borderRadius = "10px";
                    // Append instead of replacing the input
                    box.appendChild(previewImg);
                }
                previewImg.src = e.target.result;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
}





document.getElementById("productCategory").addEventListener("change", function() {
    const categoryId = this.value;
    const subCategorySelect = document.getElementById("productSubCategory");

    // Reset subcategories
    subCategorySelect.innerHTML = '<option value="">Choose Category First</option>';

    if (categoryId) {
        fetch(`../controllers/get_subcategories_contr.php?category_id=${categoryId}`)
            .then(response => response.json())
            .then(data => {
                if (data.length > 0) {
                    subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
                    data.forEach(sub => {
                        const opt = document.createElement("option");
                        opt.value = sub.id;
                        opt.textContent = sub.name;
                        subCategorySelect.appendChild(opt);
                    });
                } else {
                    subCategorySelect.innerHTML = '<option value="">No Sub Categories</option>';
                }
            })
            .catch(err => {
                console.error("Error loading subcategories:", err);
            });
    }
});




function deleteProduct(e, btn) {
    e.preventDefault();

    // get the form where this button belongs
    const form = btn.closest(".deleteProductForm");
    const productId = form.querySelector("input[name='productId']").value;

    if(!productId || !form) return;

    form.submit();
}


function deleteCategory(e, btn) {
    e.preventDefault();

    // get the form where this button belongs
    const form = btn.closest(".deleteCategoryForm");
    const categoryId = form.querySelector("input[name='categoryId']").value;

    if(!categoryId || !form) return;
    form.submit();
}



/**
 * Initialize the features section
 */
function initFeaturesSection() {
    const featuresList = document.getElementById("featuresList");
    const addFeatureBtn = document.getElementById("addFeatureBtn");

    if (!featuresList || !addFeatureBtn) return;

    addFeatureBtn.addEventListener("click", () => addFeature(featuresList));
    featuresList.addEventListener("click", (e) => removeFeature(e));
}



/**
 * Add a new feature input
 */
function addFeature(featuresList) {
    const li = document.createElement("li");
    const index = featuresList.querySelectorAll("li").length + 1;

    li.innerHTML = `
        <input type="text" name="features[]" placeholder="Feature ${index}">
        <button type="button" class="remove-feature">❌</button>
    `;

    featuresList.appendChild(li);
}



/**
 * Remove a feature input
 */
function removeFeature(e) {
    if (e.target.classList.contains("remove-feature")) {
        e.target.parentElement.remove();
    }
}


/**
 * Initialize the specifications section
 */
function initSpecificationsSection() {
    const specTable = document.getElementById("specTable").querySelector("tbody");
    const addSpecBtn = document.getElementById("addSpecBtn");

    if (!specTable || !addSpecBtn) return;

    addSpecBtn.addEventListener("click", () => addSpecification(specTable));
    specTable.addEventListener("click", (e) => removeSpecification(e));
}



/**
 * Add a new specification row
 */
function addSpecification(specTable) {
    const row = document.createElement("tr");

    row.innerHTML = `
        <th><input type="text" name="specName[]" placeholder="Specification Name"></th>
        <td><input type="text" name="specValue[]" placeholder="Specification Value"></td>
        <td><button type="button" class="remove-spec">❌</button></td>
    `;

    specTable.appendChild(row);
}



/**
 * Remove a specification row
 */
function removeSpecification(e) {
    if (e.target.classList.contains("remove-spec")) {
        e.target.closest("tr").remove();
    }
}





/**
 * MAIN VALIDATION
 */
function validateProductForm() {
    const errors = [];
    var form = document.getElementById("addProductForm");
    // Validate each section
    if (!validateImages()) errors.push("At least one product image is required.");
    if (!validateInputs()) errors.push("Title, description, price, original price, stock and initial stock are required.");
    if (!validateSelects()) errors.push("Category, subcategory, and brand must be selected.");
    if (!validateFeatures()) errors.push("At least 3 key features are required.");
    if (!validateSpecifications()) errors.push("At least 3 specifications are required.");

    if (errors.length > 0) {
        alert("⚠️ Please fix the following:\n\n" + errors.join("\n"));
        return false;
    }


    form.submit();
    return true;
}

/**
 * Validate Images
 */
function validateImages() {
    const mainImage = document.getElementById("mainImage");
    const thumbnails = document.querySelectorAll("input[name='thumbnailImage']");
    
    if (!mainImage) {
        console.error("Main image input not found in DOM!");
        return false;
    }


    let hasImage = mainImage.files && mainImage.files.length > 0;
    if (!hasImage) {
        for (const thumb of thumbnails) {
            if (thumb.files && thumb.files.length > 0) {
                hasImage = true;
                break;
            }
        }
    }
    return hasImage;
}




/**
 * Validate text inputs (title, description, price, stock etc.)
 */
function validateInputs() {
    const title = document.getElementById("productTitle").value.trim();
    const description = document.querySelector(".product-description").value.trim();
    const currentPrice = document.querySelector(".current-price input").value.trim();
    const originalPrice = document.querySelector(".original-price input").value.trim();
    const stockTextInputs = document.querySelectorAll(".stock-text input");

    if (!title || !description || !currentPrice || !originalPrice) return false;
    if (stockTextInputs.length < 2) return false;
    if (!stockTextInputs[0].value.trim() || !stockTextInputs[1].value.trim()) return false;

    return true;
}




/**
 * Validate selects (category, subcategory, brand)
 */
function validateSelects() {
    const category = document.getElementById("productCategory").value;
    const subCategory = document.getElementById("productSubCategory").value;
    const brand = document.getElementById("productBrand").value;

    return category !== "" && subCategory !== "" && brand !== "";
}




/**
 * Validate features
 */
function validateFeatures() {
    const features = document.querySelectorAll("input[name='features[]']");
    const filled = Array.from(features).filter(f => f.value.trim() !== "");
    return filled.length >= 3;
}




/**
 * Validate specifications
 */
function validateSpecifications() {
    const specNames = document.querySelectorAll("input[name='specName[]']");
    const specValues = document.querySelectorAll("input[name='specValue[]']");

    let count = 0;
    for (let i = 0; i < specNames.length; i++) {
        if (specNames[i].value.trim() !== "" && specValues[i].value.trim() !== "") {
            count++;
        }
    }
    return count >= 3;
}








