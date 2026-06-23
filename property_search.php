<?php
include 'header.php'; // adjust path if needed
?>
<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/theme.css">

  <link rel="stylesheet" href="assets/css/property-search.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400&display=swap" rel="stylesheet">
<main class="property-search-page">
  <!-- Hero / Search Section -->
  <section class="search-hero">
    <div class="overlay"></div>
    <div class="container hero-content">
      <h1>Step Into Your Future Home</h1>
      <p>Begin your journey to a space you love.</p>

      <div class="search-box">
        <div class="tabs">
          <button class="tab active">Buy</button>
          <button class="tab">Rent</button>
          <button class="tab">Lease</button>
          <button class="tab">All</button>
          <div class="tab-indicator"></div>
        </div>


     <div class="search-form">
        <select id="searchCity">
          <option value="Madurai">Madurai</option>
          <option value="Paramakudi">Paramakudi</option>
          <option value="Ramanadapuram">Ramanadapuram</option>
          <option value="Sivagangai">Sivagangai</option>
          <option value="Coimbatore">Coimbatore</option>
        </select>

        <div class="autocomplete-wrapper">
          <input type="text" id="searchKeyword" placeholder="Enter Location or Keyword" autocomplete="off" />
          <div id="autocompleteList" class="autocomplete-list"></div>
        </div>

        <button class="search-btn" type="button">
          <i class="fa fa-search"></i>
        </button>
      </div>


      </div>
    </div>
  </section>



  <!-- Intro Text -->
  <!-- <section class="intro-text">
    <div class="container">
      <h2>Buy, Sell, and Rent with Sethu Properties!</h2>
      <p>
        Finding the perfect home can be challenging, but we make it simple. Explore a wide range of listings from trusted builders and real estate agents, and discover everything you need to find your dream home in just a few clicks.
      </p>
    </div>
  </section> -->

<!-- Search Results -->
<section class="search-results">
  <div class="container">
    <p id="resultCount" class="result-count"></p>
    
    <!-- Spinner -->
    <div id="loadingSpinner" class="spinner" style="display:none;"></div>
    
    <div id="propertyResults" class="property-grid">
      <!-- JS will inject property cards here -->
    </div>
  </div>
</section>
  <section class="seller-cta-section">
 <div class="container">
 <div class="seller-cta-card">
 <div class="seller-cta-content">
 <h3>Looking to Sell or Rent Your Home? We Can Help.</h3>
 <p>List your property with us and reach thousands of qualified buyers and tenants effortlessly.</p>
 </div>
 <a href="list_property_enquiry.php" class="list-btn">List Your Property Now</a>
 </div>
 </div>
 </section>

 <!-- Recently Viewed Properties Section -->
<div class="container recently-viewed" id="recently-viewed-section" style="display: none;">
    <h2>Recently Viewed</h2>
    <div class="recent-list" id="recently-viewed-list">
        <!-- Cards will be populated here by JavaScript -->
    </div>
</div>


</main>


<?php include 'footer.php'; ?>


<script>
const tabs = document.querySelectorAll('.tabs .tab');
const indicator = document.querySelector('.tab-indicator');

function moveIndicator(tab) {
  indicator.style.width = tab.offsetWidth + 'px';
  indicator.style.left = tab.offsetLeft + 'px';
}

// Initialize
moveIndicator(document.querySelector('.tab.active'));

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    tabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    moveIndicator(tab);
    
  });
});

// Adjust on window resize
window.addEventListener('resize', () => {
  const activeTab = document.querySelector('.tab.active');
  moveIndicator(activeTab);
});


const searchBtn = document.querySelector('.search-btn');
const propertyResults = document.getElementById('propertyResults');
const searchResultsSection = document.querySelector('.search-results');

searchBtn.addEventListener('click', () => {
  const selectedTab = document.querySelector('.tab.active').textContent; // Buy, Rent, Lease
  const city = document.querySelector('.search-form select').value;
  const keyword = document.querySelector('.search-form input').value;

  const spinner = document.getElementById('loadingSpinner');
propertyResults.innerHTML = ''; // clear previous results
spinner.style.display = 'block'; // show spinner

fetch(`fetch_properties.php?type=${selectedTab}&city=${city}&keyword=${keyword}`)
  .then(res => res.json())
  .then(data => {
    spinner.style.display = 'none'; // hide spinner
    const resultCount = document.getElementById('resultCount');
    resultCount.textContent = `${data.length} properties found`;

    propertyResults.innerHTML = '';

    if(data.length === 0){
       //propertyResults.innerHTML = '<p>No properties found.</p>';
       resultCount.textContent = `No properties found.`;
    } else {
      data.forEach(prop => {
      propertyResults.innerHTML += `
        <div class="property-card">
          <div class="property-image-wrapper">
            <div class="image-spinner"></div> <!-- CSS spinner -->
            <img src="admin/${prop.thumbnail_image}" alt="${prop.title}" class="property-image" />
          </div>
          <div class="property-info">
            <h3 class="property-title">${prop.title}</h3>
            <p class="property-location"><strong>Location:</strong> ${prop.locality}, ${prop.city}</p>
            <p class="property-type"><strong>Type:</strong> ${prop.type.charAt(0).toUpperCase() + prop.type.slice(1)}</p>
            <p class="property-price"><strong>Price:</strong> ${prop.price}</p>
            <p class="property-bedrooms"><strong>Bedrooms:</strong> ${prop.bedrooms}</p>
            <p class="property-bathrooms"><strong>Bathrooms:</strong> ${prop.bathrooms}</p>
            <button class="details-btn" onclick="location.href='property_details.php?ref=${prop.slug}'">More Details</button>
          </div>
        </div>
      `;
    });

    // Remove spinner once image is loaded
    document.querySelectorAll('.property-image-wrapper img').forEach(img => {
      img.style.display = 'none'; // hide until loaded
      img.onload = () => {
        img.style.display = 'block';
        img.previousElementSibling.style.display = 'none'; // hide spinner
      };
      img.onerror = () => {
        // img.src = 'assets/images/no-image.png'; // fallback
        // img.style.display = 'block';
        // img.previousElementSibling.style.display = 'none';
      };
    });

    }

    searchResultsSection.classList.add('active');
    searchResultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });

  })
  .catch(err => {
    spinner.style.display = 'none'; // hide spinner
    propertyResults.innerHTML = '<p>Error fetching properties.</p>';
    searchResultsSection.classList.add('active');
    console.error(err);
  });



});


const keywordInput = document.getElementById('searchKeyword');
const autocompleteList = document.getElementById('autocompleteList');
const citySelect = document.getElementById('searchCity');

let debounceTimer;

function fetchAutocomplete() {
    const query = keywordInput.value.trim();
    const city = citySelect.value;

    if (query.length < 2) {
        autocompleteList.innerHTML = '';
        return;
    }

    fetch(`../autocomplete.php?term=${encodeURIComponent(query)}&city=${encodeURIComponent(city)}`)
        .then(res => res.json())
        .then(data => {
            autocompleteList.innerHTML = '';

            data.forEach(item => {
                // Highlight typed keyword in label
                const regex = new RegExp(`(${query})`, 'ig');
                const highlightedLabel = item.label.replace(regex, '<strong>$1</strong>');

                const div = document.createElement('div');
                div.classList.add('autocomplete-item');
                div.innerHTML = highlightedLabel;
                div.dataset.value = item.value; // clean DB value

                div.onclick = () => {
                    keywordInput.value = div.dataset.value; // always the real locality
                    autocompleteList.innerHTML = '';
                };

                autocompleteList.appendChild(div);
            });
        })
        .catch(err => console.error(err));
}

// Debounce input
keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(fetchAutocomplete, 300);
});

// Trigger autocomplete when city changes
citySelect.addEventListener('change', fetchAutocomplete);
document.addEventListener("DOMContentLoaded", () => {
    const recentList = JSON.parse(localStorage.getItem('recentlyViewed')) || [];
    const recentlyViewedContainer = document.getElementById('recently-viewed-section');
    const recentlyViewedList = document.getElementById('recently-viewed-list');

    // Only show the section if there are properties to display
    if (recentList.length > 0) {
        recentlyViewedContainer.style.display = 'block';
        recentlyViewedList.innerHTML = ''; // Clear previous content

        // Create cards for each recently viewed property
        recentList.forEach(prop => {
            const card = document.createElement('a');
                card.href = `property_details.php?ref=${encodeURIComponent(prop.slug)}`;
                card.classList.add('recent-card');

                const image = document.createElement('img');
                image.src = `admin/${prop.thumbnail}`;
                image.alt = prop.title;
                image.classList.add('recent-card-image');
                card.appendChild(image);

                const content = document.createElement('div');
                content.classList.add('recent-card-content');
                
                // Truncate the title
                const truncatedTitle = prop.title.length > 25 ? prop.title.substring(0, 25) + '...' : prop.title;
                const title = document.createElement('h3');
                title.textContent = truncatedTitle;
                content.appendChild(title);
                
                // Add the price and type
                const details = document.createElement('p');
                details.innerHTML = `${prop.type} | ${prop.price}`;
                content.appendChild(details);
                
                card.appendChild(content);

                recentlyViewedList.appendChild(card);
        });
    } else {
        // Hide the section if there are no properties
        recentlyViewedContainer.style.display = 'none';
    }
});

</script>