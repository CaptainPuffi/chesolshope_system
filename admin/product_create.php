<?php
include("includes/header.php");
?>
<link rel="stylesheet" href="form-style.css">
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>
                    Add Product
                    <a href="product.php" class="btn btn-danger float-end">Back</a>
                </h4>
            </div>
            <div class="card-body">
                <? alertMessage(); ?>
                <form action="code_1.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product Image</label>
                                <input type="file" name="ProductImage" class="form-control" accept=".jpg,.jpeg,.png" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product Name</label>
                                <input type="text" name="ProductName" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product Description</label>
                                <input type="text" name="ProductDescription" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Product Category</label>
                                <select name="ProductCategory" class="form-select" required>
                                    <option value="">Select Product Category</option>
                                    <option value="Tops">Tops</option>
                                    <option value="Bottoms">Bottoms</option>
                                    <option value="Outerwear">Outerwear</option>
                                    <option value="Dresses">Dresses</option>
                                    <option value="Undergarments">Undergarments</option>
                                    <option value="Footwear">Footwear</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Quantity</label>
                                <input type="number" name="Quantity" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Size</label>
                                <select name="Size" class="form-select" required>
                                    <option value="">Select Size</option>
                                    <option value="3XS">3XS</option>
                                    <option value="2XS">2XS</option>
                                    <option value="XS">XS</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                    <option value="L">L</option>
                                    <option value="XL">XL</option>
                                    <option value="2XL">2XL</option>
                                    <option value="3XL">3XL</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Price</label>
                                <input type="number" name="Price" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <br>
                            <button type="submit" name="saveUser" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>













                </form>
            </div>
        </div>
    </div>
</div>
<?php
include("includes/footer.php");
?>