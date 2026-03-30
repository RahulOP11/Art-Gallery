<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#" style="font-size: 2rem;">RP Artscape Gallery</a>
        <a class="nav-link" href="user_dashboard.php" style="color: red; font-weight: normal; font-size: 1.2rem; margin-left: 20px;">Home</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch" aria-controls="navbarSearch" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSearch">
            <form class="d-flex ms-auto" role="search" method="GET" action="">

                <input class="form-control me-2" type="search" placeholder="Search artworks section" aria-label="Search" name="query" style="width: 350px; height: 48px; font-size: 1.2rem;">
                <button class="btn btn-outline-success" type="submit" style="height: 48px; font-size: 1.1rem;">Search</button>
            </form>
        </div>
    </div>
</nav>
<style>
    .navbar {
        background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
    }
    .navbar .navbar-brand, 
    .navbar .nav-link, 
    .navbar .navbar-toggler {
        color: #fff !important;
    }
    .navbar .form-control {
        border-radius: 20px;
    }
    .navbar .btn-outline-success {
        color: #fff;
        border-color: #fff;
    }
    .navbar .btn-outline-success:hover {
        background-color: #fff;
        color: #2575fc;
    }
</style>
<style>
    .card.h-100 {
        min-height: 420px;
        max-height: 420px;
        display: flex;
        flex-direction: column;
    }
    .card-img-top {
        object-fit: cover;
        height: 220px;
        width: 100%;
    }
    .card-body {
        flex: 1 1 auto;
    }
</style>

   <?php
if (isset($_GET['query'])) {
    $q = strtolower(trim($_GET['query']));
    if (strpos($q, 'watercolor') !== false) {
        header("Location: buy_artworks.php#watercolor");
        exit;
    } elseif (strpos($q, 'acrylic') !== false) {
        header("Location: buy_artworks.php#acrylic");
        exit;
    } elseif (strpos($q, 'oil') !== false) {
        header("Location: buy_artworks.php#oil");
        exit;
    } elseif (strpos($q, 'sculpture') !== false) {
        header("Location: buy_artworks.php#sculpture");
        exit;
    } elseif (strpos($q, 'mix') !== false) {
        header("Location: buy_artworks.php#mixarts");
        exit;
    }
}
?>


<div class="container my-5">
    <!-- Watercolors Section -->
    <h2 class="mb-4" id="watercolor">Watercolor Paintings</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php
    
        $watercolors = [
            [   
                'id' => 1,
                'img' => 'images/water/w1.jpg',
                'artist' => 'Aarav Mehta',
                'medium' => 'Watercolor on Paper',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹3,500</span>'
            ],
            [
                'id' => 2,
                'img' => 'images/water/w2.jpg',
                'artist' => 'Priya Sharma',
                'medium' => 'Watercolor on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹4,200</span>'
            ],
            [
                'id' => 3,
                'img' => 'images/water/w3.jpg',
                'artist' => 'Rohan Patel',
                'medium' => 'Watercolor on Paper',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹2,800</span>'
            ],
            [
                'id' => 4,
                'img' => 'images/water/w4.jpg',
                'artist' => 'Simran Kaur',
                'medium' => 'Watercolor on Paper',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹3,900</span>'
            ],
            [
                'id' => 5,
                'img' => 'images/water/w5.jpg',
                'artist' => 'Kabir Sethi',
                'medium' => 'Watercolor on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹4,500</span>'
            ],
            [
                'id' => 6,
                'img' => 'images/water/w6.jpg',
                'artist' => 'Isha Gupta',
                'medium' => 'Watercolor on Paper',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹3,200</span>'
            ],
            [
                'id' => 7,
                'img' => 'images/water/w7.jpg',
                'artist' => 'Devansh Rao',
                'medium' => 'Watercolor on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹4,800</span>'
            ],
            [
                'id' => 8,
                'img' => 'images/water/w8.jpg',
                'artist' => 'Tanvi Deshmukh',
                'medium' => 'Watercolor on Paper',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹3,700</span>'
            ],
            [
                'id' => 9,
                'img' => 'images/water/w9.jpg',
                'artist' => 'Yash Agarwal',
                'medium' => 'Watercolor on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,100</span>'
            ]
            ];
        foreach ($watercolors as $art) {
            echo '<div class="col">
                <div class="card h-100 shadow-sm">

               <a href="do_payment.php?id='.$art['id'].'">
               <img src="'.$art['img'].'" class="card-img-top" alt="Watercolor Artwork">
                </a>
                    <div class="card-body">
                        <h5 class="card-title">'.$art['artist'].'</h5>
                        <p class="card-text"><strong>Medium:</strong> '.$art['medium'].'<br>
                        <strong>Price:</strong> '.$art['price'].'</p>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>

    <!-- Acrylic Section -->
    <h2 class="mb-4" id="acrylic">Acrylic Paintings</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php
        $acrylics = [
            [   
                'id' => 10,
                'img' => 'images/acrylic/a1.jpg',
                'artist' => 'Sneha Kapoor',
                'medium' => 'Acrylic on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,000</span>'
            ],
            [
                'id' => 11,
                'img' => 'images/acrylic/a2.jpg',
                'artist' => 'Vikram Singh',
                'medium' => 'Acrylic on Board',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹4,700</span>'
            ],
            [
                'id' => 12,
                'img' => 'images/acrylic/a3.jpg',
                'artist' => 'Meera Joshi',
                'medium' => 'Acrylic on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,200</span>'
            ],
            [
                'id' => 13,
                'img' => 'images/acrylic/a4.jpg',
                'artist' => 'Arjun Menon',
                'medium' => 'Acrylic on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,800</span>'
            ],
            [
                'id' => 14,
                'img' => 'images/acrylic/a5.jpg',
                'artist' => 'Riya Sen',
                'medium' => 'Acrylic on Board',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,400</span>'
            ],
            [
                'id' => 15,
                'img' => 'images/acrylic/a6.jpg',
                'artist' => 'Kunal Shah',
                'medium' => 'Acrylic on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,700</span>'
            ],
            [
                'id' => 16,
                'img' => 'images/acrylic/a7.jpg',
                'artist' => 'Pooja Iyer',
                'medium' => 'Acrylic on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,900</span>'
            ],
            [
                'id' => 17,
                'img' => 'images/acrylic/a8.jpg',
                'artist' => 'Samarjeet Das',
                'medium' => 'Acrylic on Board',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,100</span>'
            ],
            [
                'id' => 18,
                'img' => 'images/acrylic/a9.jpg',
                'artist' => 'Lavanya Pillai',
                'medium' => 'Acrylic on Canvas',
                'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,500</span>'
            ]
        ];
        foreach ($acrylics as $art) {
    echo '<div class="col">
        <div class="card h-100 shadow-sm">
            <a href="do_payment.php?id='.$art['id'].'">
                <img src="'.$art['img'].'" class="card-img-top" alt="Acrylic Artwork">
            </a>
            <div class="card-body">
                <h5 class="card-title">'.$art['artist'].'</h5>
                <p class="card-text"><strong>Medium:</strong> '.$art['medium'].'<br>
                <strong>Price:</strong> '.$art['price'].'</p>
            </div>
        </div>
    </div>';
}
        ?>
    </div>

    <!-- Oil Section -->
    <h2 class="mb-4" id="oil">Oil Paintings</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php
        $oils = [
            [
            'id' => 19,   
            'img' => 'images/oil/o1.jpg',
            'artist' => 'Rahul Verma',
            'medium' => 'Oil on Canvas',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹7,800</span>'
            ],
            [
            'id' => 20,
            'img' => 'images/oil/o2.jpg',
            'artist' => 'Divya Nair',
            'medium' => 'Oil on Linen',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹8,500</span>'
            ],
            [
            'id' => 21,
            'img' => 'images/oil/o3.jpg',
            'artist' => 'Amitabh Rao',
            'medium' => 'Oil on Board',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,900</span>'
            ],
            [
            'id' => 22,
            'img' => 'images/oil/o4.jpg',
            'artist' => 'Sakshi Bansal',
            'medium' => 'Oil on Canvas',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹7,200</span>'
            ],
            [
            'id' => 23,
            'img' => 'images/oil/o5.jpg',
            'artist' => 'Nikhil Suri',
            'medium' => 'Oil on Linen',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹8,100</span>'
            ],
            [
            'id' => 24,
            'img' => 'images/oil/o6.jpg',
            'artist' => 'Ritika Jain',
            'medium' => 'Oil on Board',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹7,500</span>'
            ],
            [ 
            'id' => 25,
            'img' => 'images/oil/o7.jpg',
            'artist' => 'Harshad Kulkarni',
            'medium' => 'Oil on Canvas',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹8,300</span>'
            ],
            [
            'id' => 26,
            'img' => 'images/oil/o8.jpg',
            'artist' => 'Megha Sethi',
            'medium' => 'Oil on Linen',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹7,900</span>'
            ],
            [
            'id' => 27,
            'img' => 'images/oil/o9.jpg',
            'artist' => 'Suresh Pillai',
            'medium' => 'Oil on Board',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹8,700</span>'
            ]
        ];
        foreach ($oils as $art) {
    echo '<div class="col">
        <div class="card h-100 shadow-sm">
            <a href="do_payment.php?id='.$art['id'].'">
                <img src="'.$art['img'].'" class="card-img-top" alt="Oil Artwork">
            </a>
            <div class="card-body">
                <h5 class="card-title">'.$art['artist'].'</h5>
                <p class="card-text"><strong>Medium:</strong> '.$art['medium'].'<br>
                <strong>Price:</strong> '.$art['price'].'</p>
            </div>
        </div>
    </div>';
}
        ?>
        </div>

        <!-- Sculptures Section -->
        <h2 class="mb-4" id="sculpture">Sculptures</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php
        $sculptures = [
            [
            'id' => 28,
            'img' => 'images/sculpture/s1.jpg',
            'artist' => 'Kiran Desai',
            'medium' => 'Bronze',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹12,000</span>'
            ],
            [
            'id' => 29,
            'img' => 'images/sculpture/s2.jpg',
            'artist' => 'Manish Gupta',
            'medium' => 'Marble',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹15,500</span>'
            ],
            [
            'id' => 30,
            'img' => 'images/sculpture/s3.jpg',
            'artist' => 'Sonal Jain',
            'medium' => 'Wood',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹9,800</span>'
            ],
            [
            'id' => 31,
            'img' => 'images/sculpture/s4.jpg',
            'artist' => 'Asha Reddy',
            'medium' => 'Stone',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹11,400</span>'
            ],
            [
            'id' => 32,
            'img' => 'images/sculpture/s5.jpg',
            'artist' => 'Rajeev Kumar',
            'medium' => 'Metal',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹13,200</span>'
            ],
            [  
            'id' => 33,
            'img' => 'images/sculpture/s6.jpg',
            'artist' => 'Pallavi Mishra',
            'medium' => 'Clay',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹10,700</span>'
            ],
            [
            'id' => 34,
            'img' => 'images/sculpture/s7.jpg',
            'artist' => 'Vikas Sharma',
            'medium' => 'Resin',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹14,600</span>'
            ],
            [
            'id' => 35,
            'img' => 'images/sculpture/s8.jpg',
            'artist' => 'Meena Joshi',
            'medium' => 'Terracotta',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹9,500</span>'
            ],
            [
            'id' => 36,
            'img' => 'images/sculpture/s9.jpg',
            'artist' => 'Amit Trivedi',
            'medium' => 'Glass',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹16,000</span>'
            ]
        ];
        foreach ($sculptures as $art) {
    echo '<div class="col">
        <div class="card h-100 shadow-sm">
            <a href="do_payment.php?id='.$art['id'].'">
                <img src="'.$art['img'].'" class="card-img-top" alt="Sculpture Artwork">
            </a>
            <div class="card-body">
                <h5 class="card-title">'.$art['artist'].'</h5>
                <p class="card-text"><strong>Medium:</strong> '.$art['medium'].'<br>
                <strong>Price:</strong> '.$art['price'].'</p>
            </div>
        </div>
    </div>';
}
        ?>
        </div>

        <!-- Mix Arts Section -->
        <h2 class="mb-4" id="mixarts">Mix Arts</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
        <?php
        $mixarts = [
            [ 
            'id' => 37, 
            'img' => 'images/mix/m1.jpg',
            'artist' => 'Anjali Rao',
            'medium' => 'Mixed Media',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,900</span>'
            ],
            [
            'id' => 38,
            'img' => 'images/mix/m2.jpg',
            'artist' => 'Siddharth Sen',
            'medium' => 'Collage & Acrylic',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,300</span>'
            ],
            [
            'id' => 39,
            'img' => 'images/mix/m3.jpg',
            'artist' => 'Neha Kulkarni',
            'medium' => 'Ink & Watercolor',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹4,700</span>'
            ],
            [
            'id' => 40,
            'img' => 'images/mix/m4.jpg',
            'artist' => 'Rajat Mehra',
            'medium' => 'Acrylic & Charcoal',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,400</span>'
            ],
            [
            'id' => 41,
            'img' => 'images/mix/m5.jpg',
            'artist' => 'Pallavi Singh',
            'medium' => 'Mixed Media',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,800</span>'
            ],
            [
            'id' => 42,
            'img' => 'images/mix/m6.jpg',
            'artist' => 'Vivek Anand',
            'medium' => 'Ink & Acrylic',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,600</span>'
            ],
            [
            'id' => 43,
            'img' => 'images/mix/m7.jpg',
            'artist' => 'Shreya Ghosh',
            'medium' => 'Collage & Watercolor',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,100</span>'
            ],
            [
            'id' => 44,
            'img' => 'images/mix/m8.jpg',
            'artist' => 'Aman Kapoor',
            'medium' => 'Mixed Media',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹5,200</span>'
            ],
            [
            'id' => 45,
            'img' => 'images/mix/m9.jpg',
            'artist' => 'Ira Bhatt',
            'medium' => 'Acrylic & Ink',
            'price' => '<span class="fw-bold text-danger" style="font-size:1.2rem; background: #fffbe6; padding: 2px 10px; border-radius: 8px; box-shadow: 0 1px 4px #f7e6b3;">₹6,500</span>'
            ]
        ];
        foreach ($mixarts as $art) {
    echo '<div class="col">
        <div class="card h-100 shadow-sm">
            <a href="do_payment.php?id='.$art['id'].'">
                <img src="'.$art['img'].'" class="card-img-top" alt="Mix Art Artwork">
            </a>
            <div class="card-body">
                <h5 class="card-title">'.$art['artist'].'</h5>
                <p class="card-text"><strong>Medium:</strong> '.$art['medium'].'<br>
                <strong>Price:</strong> '.$art['price'].'</p>
            </div>
        </div>
    </div>';
}
        ?>
    </div>
</div>


<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Your other scripts -->

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background: #f3f4f6; color: #6366f1; font-weight: 500;">
        <div>
            &copy; <?php echo date("Y"); ?> RP Artscape &middot; All rights reserved.
        </div>
        <div style="font-size: 0.95em; color: #6b7280;">
            Made by Prajwal S & Rahul O P 
        </div>
    </footer>
</body>
</html>