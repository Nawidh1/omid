<?php
$page_title = 'Producten';
$current_page = 'products';
require_once 'includes/header.php';

// Producten die verkrijgbaar zijn in de kapperzaak
$products = [
    ['name' => 'Premium Shampoo', 'price' => 12.50, 'description' => 'Zachte shampoo voor alle haartypes', 'image' => 'images/hero.JPG'],
    ['name' => 'Herstellende Conditioner', 'price' => 13.90, 'description' => 'Intensieve conditioner voor beschadigd haar', 'image' => 'images/hero.JPG'],
    ['name' => 'Argan Hair Oil', 'price' => 15.00, 'description' => 'Natuurlijke argan olie voor glanzend haar', 'image' => 'images/hero.JPG'],
    ['name' => 'Styling Gel', 'price' => 9.95, 'description' => 'Sterke hold gel voor perfecte styling', 'image' => 'images/hero.JPG'],
    ['name' => 'Hair Mask', 'price' => 18.50, 'description' => 'Voedend masker voor diepe verzorging', 'image' => 'images/hero.JPG'],
    ['name' => 'Beard Oil', 'price' => 14.95, 'description' => 'Verzorgende olie voor baard en huid', 'image' => 'images/hero.JPG'],
    ['name' => 'Hair Spray', 'price' => 11.25, 'description' => 'Flexibele hairspray voor langdurige fixatie', 'image' => 'images/hero.JPG'],
    ['name' => 'Scalp Treatment', 'price' => 16.75, 'description' => 'Kalmerende behandeling voor gevoelige hoofdhuid', 'image' => 'images/hero.JPG'],
];
?>


<!-- Products Section -->
<section class="products-section py-5">
    <div class="container">
        <!-- Page header -->
        <div class="styled-header text-center py-5 mb-5">
            <div class="header-icon mb-3">
                <i class="fas fa-crown"></i>
            </div>
            <h1 class="styled-title mb-3">Onze Producten</h1>
            <p class="styled-subtitle mb-4">Hoogwaardige haarverzorgingsproducten</p>
            <div class="header-ornament">
                <div class="ornament-line"></div>
                <div class="ornament-diamond"></div>
                <div class="ornament-line"></div>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($products as $index => $product): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="enhanced-product-card" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <!-- Product image with overlay -->
                        <div class="product-image-wrapper">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                 class="product-image" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>">
                            
                            <!-- Image overlay with price -->
                            <div class="product-overlay">
                                <div class="price-badge">
                                    <span class="currency">€</span>
                                    <span class="amount"><?php echo number_format($product['price'], 2, ',', '.'); ?></span>
                                </div>
                            </div>
                            
                            <!-- Quick action buttons -->
                            <div class="product-actions">
                                <button class="action-btn info-btn" title="Meer informatie">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                                <button class="action-btn favorite-btn" title="Toevoegen aan favorieten">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Product content -->
                        <div class="product-content">
                            <div class="product-category">Haarverzorging</div>
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            
                            
                            <!-- Availability and price -->
                            <div class="product-footer">
                                <div class="availability-status">
                                    <div class="status-indicator available"></div>
                                    <span>Beschikbaar in salon</span>
                                </div>
                                <div class="product-price">
                                    <span class="price">€<?php echo number_format($product['price'], 2, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</div>

<?php require_once 'includes/footer.php'; ?>


