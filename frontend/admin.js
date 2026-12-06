
document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // STOCKWISE ADMIN DASHBOARD
    // =====================================

    const PRODUCTS_KEY = "stockwiseProducts";
    const ORDERS_KEY = "stockwiseOrders";
    const MAX_IMAGE_SIZE = 1024 * 1024; // 1 MB

    // Default products
    const defaultProducts = [
        {
            id: 1,
            name: "Wireless Headphones",
            category: "Electronics",
            price: 49.99,
            stock: 15,
            description: "High-quality wireless headphones.",
            image: "images/headphones.png"
        },
        {
            id: 2,
            name: "Smart Watch",
            category: "Accessories",
            price: 79.99,
            stock: 8,
            description: "Smart watch with useful features.",
            image: "images/watch.png"
        },
        {
            id: 3,
            name: "Desk Organizer",
            category: "Office",
            price: 19.99,
            stock: 20,
            description: "Organizer for your workspace.",
            image: "images/organizer.png"
        }
    ];

    // Load shared products
    let products = JSON.parse(localStorage.getItem(PRODUCTS_KEY));

    if (!products) {
        products = defaultProducts;
        saveProducts();
    }

    let editingId = null;

    // Get HTML elements
    const productForm = document.getElementById("product-form");
    const productImage = document.getElementById("product-image");
    const imagePreview = document.getElementById("image-preview");
    const formContainer = document.getElementById("product-form-container");
    const addProductButton = document.getElementById("add-product-button");

    // =====================================
    // SAVE PRODUCTS
    // =====================================

    function saveProducts() {
        try {
            localStorage.setItem(PRODUCTS_KEY, JSON.stringify(products));
            return true;
        } catch (error) {
            alert("Storage is full. Please use a smaller product image.");
            return false;
        }
    }

    // =====================================
    // IMAGE UPLOAD AND PREVIEW
    // =====================================

    function readImage(file) {

        return new Promise(function (resolve, reject) {

            const reader = new FileReader();

            reader.onload = function () {
                resolve(reader.result);
            };

            reader.onerror = function () {
                reject(new Error("Could not read the selected image."));
            };

            reader.readAsDataURL(file);
        });
    }

    if (productImage) {

        productImage.addEventListener("change", function () {

            const file = productImage.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith("image/")) {
                alert("Please select a valid image.");
                productImage.value = "";
                return;
            }

            if (file.size > MAX_IMAGE_SIZE) {
                alert("Image must be smaller than 1 MB.");
                productImage.value = "";
                return;
            }

            const reader = new FileReader();

            reader.onload = function () {
                imagePreview.src = reader.result;
                imagePreview.style.display = "block";
            };

            reader.readAsDataURL(file);
        });
    }

    // =====================================
    // DISPLAY PRODUCTS
    // =====================================

    function renderProducts() {

        const productList = document.getElementById("admin-product-list");

        if (!productList) return;

        productList.innerHTML = "";

        products.forEach(function (product) {

            const row = document.createElement("tr");

            const idCell = document.createElement("td");
            idCell.textContent = product.id;

            const nameCell = document.createElement("td");

            const thumbnail = document.createElement("img");
            thumbnail.src = product.image || "images/headphones.png";
            thumbnail.alt = product.name;
            thumbnail.style.width = "40px";
            thumbnail.style.height = "40px";
            thumbnail.style.objectFit = "contain";
            thumbnail.style.marginRight = "10px";
            thumbnail.style.verticalAlign = "middle";

            nameCell.appendChild(thumbnail);
            nameCell.appendChild(document.createTextNode(product.name));

            const categoryCell = document.createElement("td");
            categoryCell.textContent = product.category;

            const priceCell = document.createElement("td");
            priceCell.textContent =
                "€" + Number(product.price).toFixed(2);

            const stockCell = document.createElement("td");
            stockCell.textContent = product.stock;

            const actionsCell = document.createElement("td");

            const editButton = document.createElement("button");
            editButton.textContent = "Edit";
            editButton.type = "button";

            editButton.addEventListener("click", function () {
                editProduct(product.id);
            });

            const deleteButton = document.createElement("button");
            deleteButton.textContent = "Delete";
            deleteButton.type = "button";

            deleteButton.addEventListener("click", function () {
                deleteProduct(product.id);
            });

            actionsCell.appendChild(editButton);
            actionsCell.appendChild(deleteButton);

            row.appendChild(idCell);
            row.appendChild(nameCell);
            row.appendChild(categoryCell);
            row.appendChild(priceCell);
            row.appendChild(stockCell);
            row.appendChild(actionsCell);

            productList.appendChild(row);
        });

        updateDashboard();
        renderInventory();
    }

    // =====================================
    // UPDATE DASHBOARD STATISTICS
    // =====================================

    function updateDashboard() {

        document.getElementById("total-products").textContent =
            products.length;

        const totalStock = products.reduce(function (total, product) {
            return total + Number(product.stock);
        }, 0);

        document.getElementById("total-stock").textContent =
            totalStock;

        const lowStock = products.filter(function (product) {
            return Number(product.stock) <= 5;
        }).length;

        document.getElementById("low-stock").textContent =
            lowStock;

        const orders = JSON.parse(
            localStorage.getItem(ORDERS_KEY)
        ) || [];

        document.getElementById("total-orders").textContent =
            orders.length;
    }

    // =====================================
    // ADD OR UPDATE PRODUCT
    // =====================================

    if (productForm) {

        productForm.addEventListener("submit", async function (event) {

            event.preventDefault();

            const name =
                document.getElementById("product-name").value.trim();

            const category =
                document.getElementById("product-category").value;

            const price =
                Number(document.getElementById("product-price").value);

            const stock =
                Number(document.getElementById("product-stock").value);

            const description =
                document.getElementById("product-description").value.trim();

            const selectedFile = productImage.files[0];

            if (
                !name ||
                !category ||
                !Number.isFinite(price) ||
                price <= 0 ||
                !Number.isInteger(stock) ||
                stock < 0 ||
                !description
            ) {
                alert("Please enter valid product information.");
                return;
            }

            // Validate selected image
            if (selectedFile) {

                if (!selectedFile.type.startsWith("image/")) {
                    alert("Please select a valid image.");
                    return;
                }

                if (selectedFile.size > MAX_IMAGE_SIZE) {
                    alert("Image must be smaller than 1 MB.");
                    return;
                }
            }

            try {

                // Keep existing image when editing without a new upload
                let image = "";

                if (editingId !== null) {

                    const existingProduct = products.find(function (product) {
                        return Number(product.id) === Number(editingId);
                    });

                    image = existingProduct ? existingProduct.image : "";
                }

                // Read newly selected image
                if (selectedFile) {
                    image = await readImage(selectedFile);
                }

                // Update existing product
                if (editingId !== null) {

                    products = products.map(function (product) {

                        if (Number(product.id) === Number(editingId)) {

                            return {
                                ...product,
                                name: name,
                                category: category,
                                price: price,
                                stock: stock,
                                description: description,
                                image: image
                            };
                        }

                        return product;
                    });

                } else {

                    // Create new product
                    const newProduct = {
                        id: products.length
                            ? Math.max(...products.map(function (product) {
                                return Number(product.id);
                            })) + 1
                            : 1,

                        name: name,
                        category: category,
                        price: price,
                        stock: stock,
                        description: description,
                        image: image || "images/headphones.png"
                    };

                    products.push(newProduct);
                }

                // Save products
                if (!saveProducts()) {
                    products = JSON.parse(
                        localStorage.getItem(PRODUCTS_KEY)
                    ) || [];

                    return;
                }

                // Reset form
                productForm.reset();

                imagePreview.src = "";
                imagePreview.style.display = "none";

                editingId = null;

                formContainer.hidden = true;

                addProductButton.textContent = "+ Add Product";

                renderProducts();

                alert("Product saved successfully!");

            } catch (error) {

                alert("There was a problem uploading the image.");

            }

        });
    }

    // =====================================
    // EDIT PRODUCT
    // =====================================

    function editProduct(id) {

        const product = products.find(function (item) {
            return Number(item.id) === Number(id);
        });

        if (!product) return;

        editingId = product.id;

        document.getElementById("product-name").value = product.name;
        document.getElementById("product-category").value = product.category;
        document.getElementById("product-price").value = product.price;
        document.getElementById("product-stock").value = product.stock;
        document.getElementById("product-description").value =
            product.description;

        // Clear file input
        productImage.value = "";

        // Show current product image
        if (product.image) {
            imagePreview.src = product.image;
            imagePreview.style.display = "block";
        } else {
            imagePreview.style.display = "none";
        }

        formContainer.hidden = false;
        addProductButton.textContent = "Update Product";

        formContainer.scrollIntoView({
            behavior: "smooth"
        });
    }

    // =====================================
    // DELETE PRODUCT
    // =====================================

    function deleteProduct(id) {

        if (!confirm("Are you sure you want to delete this product?")) {
            return;
        }

        products = products.filter(function (product) {
            return Number(product.id) !== Number(id);
        });

        if (!saveProducts()) return;

        renderProducts();
    }

    // =====================================
    // ADD PRODUCT BUTTON
    // =====================================

    addProductButton.addEventListener("click", function () {

        editingId = null;

        productForm.reset();

        imagePreview.src = "";
        imagePreview.style.display = "none";

        formContainer.hidden = false;

        this.textContent = "Save Product";

        formContainer.scrollIntoView({
            behavior: "smooth"
        });
    });

    // =====================================
    // CANCEL BUTTON
    // =====================================

    document.getElementById("cancel-product").addEventListener(
        "click",
        function () {

            productForm.reset();

            editingId = null;

            imagePreview.src = "";
            imagePreview.style.display = "none";

            formContainer.hidden = true;

            addProductButton.textContent = "+ Add Product";
        }
    );

    // =====================================
    // DISPLAY INVENTORY
    // =====================================

    function renderInventory() {

        const inventoryList =
            document.getElementById("inventory-list");

        if (!inventoryList) return;

        inventoryList.innerHTML = "";

        products.forEach(function (product) {

            const row = document.createElement("p");

            const status = Number(product.stock) <= 5
                ? "Low Stock"
                : "Available";

            row.textContent =
                product.name + " — " +
                product.stock + " units — " + status;

            inventoryList.appendChild(row);
        });
    }

    // =====================================
    // DISPLAY ORDERS
    // =====================================

    function renderOrders() {

        const orderList =
            document.getElementById("admin-order-list");

        if (!orderList) return;

        const orders = JSON.parse(
            localStorage.getItem(ORDERS_KEY)
        ) || [];

        orderList.innerHTML = "";

        orders.forEach(function (order) {

            const row = document.createElement("tr");

            const orderId = document.createElement("td");
            orderId.textContent = order.orderId;

            const customer = document.createElement("td");
            customer.textContent = order.customerName || "Customer";

            const date = document.createElement("td");
            date.textContent = order.orderDate || "Not available";

            const total = document.createElement("td");
            total.textContent =
                "€" + Number(order.total).toFixed(2);

            const payment = document.createElement("td");
            payment.textContent = order.paymentMethod || "Not available";

            row.appendChild(orderId);
            row.appendChild(customer);
            row.appendChild(date);
            row.appendChild(total);
            row.appendChild(payment);

            orderList.appendChild(row);
        });
    }

    // =====================================
    // PRINT REPORT
    // =====================================

    document.getElementById("print-report").addEventListener(
        "click",
        function () {
            window.print();
        }
    );

    // =====================================
    // INITIAL DISPLAY
    // =====================================

    renderProducts();
    renderOrders();

});
