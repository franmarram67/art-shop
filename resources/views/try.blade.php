<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masonry Layout Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<!-- Solution 1: JavaScript-based distribution -->
<section class="mb-12">
    <h2 class="text-2xl font-bold mb-4">Solution 1: JavaScript Column Distribution</h2>
    <div id="masonry-js" class="[column-count:1] sm:[column-count:2] md:[column-count:3] lg:[column-count:4] xl:[column-count:5] gap-4 space-y-4">
        <!-- Images will be distributed by JavaScript -->
    </div>
</section>

<!-- Solution 2: CSS Grid with auto-fit -->
<section class="mb-12">
    <h2 class="text-2xl font-bold mb-4">Solution 2: CSS Grid with Auto-Fit</h2>
    <div class="grid grid-cols-[repeat(auto-fit,minmax(250px,1fr))] gap-4">
        <div class="grid gap-4" id="col-0"></div>
        <div class="grid gap-4" id="col-1"></div>
        <div class="grid gap-4" id="col-2"></div>
        <div class="grid gap-4" id="col-3"></div>
        <div class="grid gap-4" id="col-4"></div>
    </div>
</section>

<!-- Solution 3: Flexbox columns -->
<section class="mb-12">
    <h2 class="text-2xl font-bold mb-4">Solution 3: Flexbox Masonry</h2>
    <div class="flex gap-4" id="flex-masonry">
        <!-- Columns will be created dynamically -->
    </div>
</section>

<script>
// Solution 1: JavaScript column distribution
function createMasonryJS() {
    const container = document.getElementById('masonry-js');
    const images = [
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
    ];

    // Get number of columns based on screen width
    function getColumnCount() {
        const width = window.innerWidth;
        if (width >= 1280) return 5; // xl
        if (width >= 1024) return 4; // lg  
        if (width >= 768) return 3;  // md
        if (width >= 640) return 2;  // sm
        return 1;
    }

    function distributeMasonry() {
        container.innerHTML = '';
        const columnCount = getColumnCount();
        const columns = Array.from({length: columnCount}, () => []);
        const columnHeights = Array(columnCount).fill(0);

        images.forEach((src, index) => {
            // Find shortest column
            const shortestColumnIndex = columnHeights.indexOf(Math.min(...columnHeights));
            
            const img = document.createElement('img');
            img.src = src;
            img.className = 'w-full object-cover break-inside-avoid mb-4';
            img.id = `js-${index}`;
            
            columns[shortestColumnIndex].push(img);
            // Estimate height (you'd want to load images to get actual heights)
            columnHeights[shortestColumnIndex] += 300;
        });

        // Create column divs and append images
        columns.forEach(columnImages => {
            const columnDiv = document.createElement('div');
            columnImages.forEach(img => columnDiv.appendChild(img));
            container.appendChild(columnDiv);
        });
    }

    distributeMasonry();
    window.addEventListener('resize', distributeMasonry);
}

// Solution 2: CSS Grid approach
function createGridMasonry() {
    const images = [
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
    ];

    const columnHeights = [0, 0, 0, 0, 0];
    
    images.forEach((src, index) => {
        const shortestCol = columnHeights.indexOf(Math.min(...columnHeights));
        const colElement = document.getElementById(`col-${shortestCol}`);
        
        if (colElement) {
            const img = document.createElement('img');
            img.src = src;
            img.className = 'w-full object-cover';
            img.id = `grid-${index}`;
            colElement.appendChild(img);
            
            // Estimate height increment
            columnHeights[shortestCol] += 300;
        }
    });
}

// Solution 3: Flexbox masonry
function createFlexMasonry() {
    const container = document.getElementById('flex-masonry');
    const images = [
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
        'https://images.unsplash.com/photo-1549289524-06cf8837ace5?w=400',
        'https://www.theartstory.org/images20/works/rococo_1.jpg',
    ];

    function getColumnCount() {
        const width = window.innerWidth;
        if (width >= 1280) return 5;
        if (width >= 1024) return 4;
        if (width >= 768) return 3;
        if (width >= 640) return 2;
        return 1;
    }

    function createColumns() {
        container.innerHTML = '';
        const columnCount = getColumnCount();
        const columns = [];
        const columnHeights = Array(columnCount).fill(0);

        // Create column elements
        for (let i = 0; i < columnCount; i++) {
            const column = document.createElement('div');
            column.className = 'flex-1 space-y-4';
            columns.push(column);
            container.appendChild(column);
        }

        // Distribute images
        images.forEach((src, index) => {
            const shortestColumnIndex = columnHeights.indexOf(Math.min(...columnHeights));
            
            const img = document.createElement('img');
            img.src = src;
            img.className = 'w-full object-cover';
            img.id = `flex-${index}`;
            
            columns[shortestColumnIndex].appendChild(img);
            columnHeights[shortestColumnIndex] += 300; // Estimate
        });
    }

    createColumns();
    window.addEventListener('resize', createColumns);
}

// Initialize all solutions
createMasonryJS();
createGridMasonry();
createFlexMasonry();
</script>

</body>
</html>