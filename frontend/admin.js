
document.addEventListener("DOMContentLoaded", function () {
    const API_URL = "admin-api.php";

    // CSRF token from admin.php
    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')?.content || "";

    // HTML elements
    const productForm = document.getElementById("product-form");
    const formContainer = document.getElementById("product-form-container");
    const addButton = document.getElementById("add-product-button");
    const cancelButton = document.getElementById("cancel-product");
    const imageInput = document.getElementById("product-image");
    const imagePreview = document.getElementById("image-preview");
    const productTable = document.getElementById("admin-product-list");
    const orderTable = document.getElementById("admin-order-list");
    const inventoryContainer = document.getElementById("inventory-list");
    const saveButton = document.getElementById("save-product-button");

    let editingProductId = null;
    let products = [];

    const orderStatuses = [
        "Pending",
        "Processing",
        "Shipped",
        "Completed",
        "Cancelled"
    ];

    // Escape values before displaying database content in HTML.
    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            }[char];
        });
    }

    // Format prices in euros.
    function money(value) {
        return "€" + Number(value || 0).toFixed(2);
    }

    // Send requests to admin-api.php.
    // Return the complete response so both data and message are available.
    async function apiRequest(action, options = {}) {
        const response = await fetch(
            `${API_URL}?action=${encodeURIComponent(action)}`,
            options
        );

        let result;

        try {
            result = await response.json();
        } catch {
            throw new Error("The server returned an invalid response.");
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Request failed.");
        }

        return result;
    }

    // Create a secure POST request body.
    function createPostBody(data) {
        const body = new URLSearchParams();

        body.append("csrf_token", csrfToken);

        Object.entries(data).forEach(([key, value]) => {
            body.append(key, value);
        });

        return body;
    }

    // Load dashboard statistics.
    async function loadStatistics() {
        try {
            const response = await apiRequest("stats");
            const stats = response.data;

            if (!stats) {
                throw new Error("Statistics could not be loaded.");
            }

            document.getElementById("total-products").textContent =
                stats.total_products;

            document.getElementById("total-orders").textContent =
                stats.total_orders;

            document.getElementById("total-stock").textContent =
                stats.total_stock;

            document.getElementById("low-stock").textContent =
                stats.low_stock;

        } catch (error) {
            console.error("Statistics error:", error);
        }
    }

    // Load products from the database.
    async function loadProducts() {
        try {
            const response = await apiRequest("products");
            products = Array.isArray(response.data) ? response.data : [];

            renderProducts();

        } catch (error) {
            console.error("Product loading error:", error);

            if (productTable) {
                productTable.innerHTML =
                    `<tr><td colspan="6">${escapeHTML(error.message)}</td></tr>`;
            }
        }
    }

    // Display products in the product table.
    function renderProducts() {
        if (!productTable) return;

        if (!products.length) {
            productTable.innerHTML =
                '<tr><td colspan="6">No products found.</td></tr>';
            return;
        }

        productTable.innerHTML = products.map(product => `
            <tr>
                <td>${Number(product.product_id)}</td>
                <td>${escapeHTML(product.product_name)}</td>
                <td>${escapeHTML(product.category_name)}</td>
                <td>${money(product.price)}</td>
                <td>${Number(product.stock_quantity)}</td>
                <td>
                    <button
                        type="button"
                        class="edit-product"
                        data-id="${Number(product.product_id)}"
                    >Edit</button>

                    <button
                        type="button"
                        class="delete-product"
                        data-id="${Number(product.product_id)}"
                    >Delete</button>
                </td>
            </tr>
        `).join("");
    }

    // Reset and close the product form.
    function closeProductForm() {
        if (productForm) {
            productForm.reset();
        }

        editingProductId = null;

        if (saveButton) {
            saveButton.textContent = "Save Product";
            saveButton.disabled = false;
        }

        if (imagePreview) {
            imagePreview.src = "";
            imagePreview.style.display = "none";
        }

        if (formContainer) {
            formContainer.hidden = true;
        }
    }

    // Open the form for adding a product.
    addButton?.addEventListener("click", function () {
        closeProductForm();

        if (formContainer) {
            formContainer.hidden = false;
            formContainer.scrollIntoView({ behavior: "smooth" });
        }
    });

    // Cancel product form.
    cancelButton?.addEventListener("click", closeProductForm);

    // Preview the selected product image.
    imageInput?.addEventListener("change", function () {
        const file = imageInput.files[0];

        if (!file) {
            if (imagePreview) {
                imagePreview.style.display = "none";
                imagePreview.src = "";
            }
            return;
        }

        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/webp"
        ];

        if (!allowedTypes.includes(file.type)) {
            alert("Please select a JPG, PNG or WEBP image.");
            imageInput.value = "";

            if (imagePreview) {
                imagePreview.style.display = "none";
                imagePreview.src = "";
            }
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert("Image must be smaller than 2 MB.");
            imageInput.value = "";

            if (imagePreview) {
                imagePreview.style.display = "none";
                imagePreview.src = "";
            }
            return;
        }

        if (imagePreview) {
            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = "block";
        }
    });

    // Handle Edit and Delete product buttons.
    productTable?.addEventListener("click", function (event) {
        const editButton = event.target.closest(".edit-product");
        const deleteButton = event.target.closest(".delete-product");

        // Edit product.
        if (editButton) {
            const productId = Number(editButton.dataset.id);

            const product = products.find(
                item => Number(item.product_id) === productId
            );

            if (!product) {
                alert("Product not found.");
                return;
            }

            editingProductId = productId;

            document.getElementById("product-name").value =
                product.product_name;

            document.getElementById("product-category").value =
                product.category_id;

            document.getElementById("product-price").value =
                product.price;

            document.getElementById("product-stock").value =
                product.stock_quantity;

            document.getElementById("product-description").value =
                product.description || "";

            if (imageInput) {
                imageInput.value = "";
            }

            if (imagePreview) {
                if (product.image_path) {
                    imagePreview.src = product.image_path;
                    imagePreview.style.display = "block";
                } else {
                    imagePreview.src = "";
                    imagePreview.style.display = "none";
                }
            }

            if (saveButton) {
                saveButton.textContent = "Update Product";
            }

            if (formContainer) {
                formContainer.hidden = false;
                formContainer.scrollIntoView({ behavior: "smooth" });
            }
        }

        // Delete product.
        if (deleteButton) {
            const productId = Number(deleteButton.dataset.id);

            if (confirm("Are you sure you want to delete this product?")) {
                deleteProduct(productId);
            }
        }
    });

    // Add or update a product.
    productForm?.addEventListener("submit", async function (event) {
        event.preventDefault();

        if (!saveButton) return;

        const formData = new FormData(productForm);

        formData.append("csrf_token", csrfToken);

        if (editingProductId !== null) {
            formData.append("product_id", editingProductId);
        }

        const wasEditing = editingProductId !== null;

        saveButton.disabled = true;
        saveButton.textContent = "Saving...";

        try {
            const response = await apiRequest("save_product", {
                method: "POST",
                body: formData
            });

            alert(response.message || "Product saved successfully.");

            closeProductForm();

            await Promise.all([
                loadProducts(),
                loadStatistics(),
                loadInventory()
            ]);

        } catch (error) {
            alert(error.message);

        } finally {
            saveButton.disabled = false;

            if (editingProductId !== null) {
                saveButton.textContent = "Update Product";
            } else {
                saveButton.textContent = "Save Product";
            }
        }
    });

    // Delete a product.
    async function deleteProduct(productId) {
        try {
            const response = await apiRequest("delete_product", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: createPostBody({
                    product_id: productId
                }).toString()
            });

            alert(response.message || "Product deleted successfully.");

            await Promise.all([
                loadProducts(),
                loadStatistics(),
                loadInventory()
            ]);

        } catch (error) {
            alert(error.message);
        }
    }

    // Load customer orders from the database.
    async function loadOrders() {
        if (!orderTable) return;

        try {
            const response = await apiRequest("orders");
            const orders = Array.isArray(response.data) ? response.data : [];

            if (!orders.length) {
                orderTable.innerHTML =
                    '<tr><td colspan="6">No orders found.</td></tr>';
                return;
            }

            orderTable.innerHTML = orders.map(order => {
                const currentStatus = orderStatuses.includes(order.order_status)
                    ? order.order_status
                    : "Pending";

                const options = orderStatuses.map(status => `
                    <option
                        value="${status}"
                        ${status === currentStatus ? "selected" : ""}
                    >
                        ${status}
                    </option>
                `).join("");

                return `
                    <tr>
                        <td>#${Number(order.order_id)}</td>
                        <td>${escapeHTML(order.full_name)}</td>
                        <td>${escapeHTML(order.order_date)}</td>
                        <td>${money(order.total_amount)}</td>
                        <td>${escapeHTML(order.payment_method || "N/A")}</td>
                        <td>
                            <select
                                class="order-status-select"
                                data-id="${Number(order.order_id)}"
                            >
                                ${options}
                            </select>

                            <button
                                type="button"
                                class="update-order-status"
                                data-id="${Number(order.order_id)}"
                            >
                                Update
                            </button>
                        </td>
                    </tr>
                `;
            }).join("");

        } catch (error) {
            console.error("Order loading error:", error);

            orderTable.innerHTML =
                `<tr><td colspan="6">${escapeHTML(error.message)}</td></tr>`;
        }
    }

    // Update an order's status in the database.
    orderTable?.addEventListener("click", async function (event) {
        const updateButton =
            event.target.closest(".update-order-status");

        if (!updateButton) return;

        const orderId = Number(updateButton.dataset.id);

        const statusSelect = orderTable.querySelector(
            `.order-status-select[data-id="${orderId}"]`
        );

        if (!statusSelect) return;

        const newStatus = statusSelect.value;

        if (!orderStatuses.includes(newStatus)) {
            alert("Invalid order status.");
            return;
        }

        updateButton.disabled = true;
        updateButton.textContent = "Updating...";

        try {
            const response = await apiRequest("update_order_status", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: createPostBody({
                    order_id: orderId,
                    order_status: newStatus
                }).toString()
            });

            alert(response.message || "Order status updated.");

            await Promise.all([
                loadOrders(),
                loadStatistics()
            ]);

        } catch (error) {
            alert(error.message);

        } finally {
            updateButton.disabled = false;
            updateButton.textContent = "Update";
        }
    });

    // Load inventory from the database.
    async function loadInventory() {
        if (!inventoryContainer) return;

        try {
            const response = await apiRequest("inventory");
            const inventory = Array.isArray(response.data)
                ? response.data
                : [];

            if (!inventory.length) {
                inventoryContainer.innerHTML =
                    "<p>No inventory found.</p>";
                return;
            }

            inventoryContainer.innerHTML = `
                <div class="admin-table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Stock Quantity</th>
                                <th>Unit Price</th>
                                <th>Stock Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            ${inventory.map(item => {
                                const quantity = Number(item.stock_quantity);

                                let status = "In Stock";

                                if (quantity === 0) {
                                    status = "Out of Stock";
                                } else if (quantity <= 5) {
                                    status = "Low Stock";
                                }

                                return `
                                    <tr>
                                        <td>${escapeHTML(item.product_name)}</td>
                                        <td>${escapeHTML(item.category_name)}</td>
                                        <td>${quantity}</td>
                                        <td>${money(item.price)}</td>
                                        <td>${status}</td>
                                    </tr>
                                `;
                            }).join("")}
                        </tbody>
                    </table>
                </div>
            `;

        } catch (error) {
            console.error("Inventory loading error:", error);
            inventoryContainer.textContent = error.message;
        }
    }

    // Print the inventory report.
    document.getElementById("print-report")
        ?.addEventListener("click", function () {
            window.print();
        });

    // Load all information when the admin page opens.
    loadStatistics();
    loadProducts();
    loadOrders();
    loadInventory();
});
