<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - MacBook Pro 16"</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/dashbord/update_product.css'])
</head>
<body>

<div class="form-container">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">Edit Product</h1>
        <p class="page-subtitle">Update the details for "MacBook Pro 16" (SKU: MBP-16-2024).</p>
    </div>

    <!-- Edit Product Form -->
    <form id="editProductForm" action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- This is for Laravel to handle a PUT request for updating -->

        <!-- Product Images Gallery -->
        <div class="form-section">
            <div class="gallery-header">
                <h4 class="gallery-title"><i class="fas fa-images"></i> Product Images</h4>
            </div>
            
           <!-- Existing Images -->
<div class="gallery-grid" id="existingImagesContainer">
    @foreach ($product->images as $img)
        <div class="gallery-item" id="image-{{ $img->id }}">
            <img src="{{ asset('storage/' . $img->url) }}" alt="Product Image">

            <button type="button"
                    class="remove-image-btn"
                    onclick="removeExistingImage({{ $img->id }})">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    @endforeach
</div>


            <!-- Add New Images -->
            <div class="image-upload-container" onclick="document.getElementById('newProductImageInput').click()">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Upload New Images</span>
                <input type="file" id="newProductImageInput" name="new_images[]" multiple accept="image/*" style="display:none" onchange="handleNewImageUpload(event)">
            </div>
            <div id="newImagesPreview" class="new-images-preview"></div>
        </div>

        <!-- Product Information -->
        <div class="form-section">
            <h4><i class="fas fa-info-circle"></i> Product Information</h4>
            <div class="form-grid">
                <div class="form-group">
                    <label for="productName">Product Name</label>
                    <input type="text" name="name" class="form-control" id="productName" value="{{ $product->name }}" required>
                </div>
                <div class="form-group">
                    <label for="productCategory">Category</label>
                    <select class="form-control" id="productCategory" name="category_id" required>
                            @foreach ($categories as $category)
                          <option value="{{ $category->id }}"
                           {{ $category->id == $product->category_id ? 'selected' : '' }}>
                            {{ $category->name }}
                             </option>
                               @endforeach
                    </select>

                </div>
            </div>
        </div>

        <!-- Pricing and Inventory -->
        <div class="form-section">
            <h4><i class="fas fa-dollar-sign"></i> Pricing & Inventory</h4>
            <div class="form-grid">
                <div class="form-group">
                    <label for="productPrice">Price</label>
                    <input type="number" name="price" class="form-control" id="productPrice" value="{{$product->price}}" step="0.01" required>
                </div>
                <div class="form-group">
                    <label for="productQuantity">Stock Quantity</label>
                    <input type="number" name="quantity" class="form-control" id="productQuantity" value="{{ $product->quantity }}" step="1" required>
                </div>
            </div>
        </div>

        <!-- Product Description -->
        <div class="form-section">
            <h4><i class="fas fa-align-left"></i> Product Description</h4>
            <div class="form-group">
                <label for="productDescription">Full Description</label>
                <textarea class="form-control" name="description" id="productDescription" rows="6">{{ $product->description }}</textarea>
            </div>
        </div>

       <button type="submit" class="btn-primary-custom">Update Product</button>
    </form>
      <div class="form-actions">  
            <button type="button" class="btn-secondary-custom" onclick="window.history.back();">Cancel</button>
        </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // --- Image Handling Functions ---

    // Handle uploading new images
    function handleNewImageUpload(event) {
        const files = event.target.files;
        const previewContainer = document.getElementById('newImagesPreview');
        
        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const imageDiv = document.createElement('div');
                    imageDiv.className = 'new-image-item';
                    imageDiv.innerHTML = `<img src="${e.target.result}" alt="New Product Image">`;
                    previewContainer.appendChild(imageDiv);
                };
                
                reader.readAsDataURL(file);
            }
        }
    }

    // Remove an existing image from the gallery
   function removeExistingImage(imageId) {

    fetch(`/product-images/${imageId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('image-' + imageId).remove();
        }
    });
}
    
    // --- Form Submission (Frontend Demo) ---

    // --- Delete Product Confirmation ---
    function confirmDeleteProduct() {
        if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
            alert('Product would be deleted. (Frontend Demo)');
            // In a real app, you would redirect to a delete route.
            // window.location.href = '/products/123/delete';
        }
    }
</script>

</body>
</html>