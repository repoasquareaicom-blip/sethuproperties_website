document.getElementById('propertySearchForm').addEventListener('submit', function(e){
    e.preventDefault();

    const keyword = document.getElementById('keyword').value.toLowerCase();
    const type = document.getElementById('type').value;
    const transaction = document.getElementById('transaction').value;
    const budget = document.getElementById('budget').value;

    // Sample properties (can be fetched from DB later)
    const properties = [
        {
            id: 1,
            title: "Modern Villa in Madurai",
            city: "madurai",
            type: "villa",
            transaction: "buy",
            price: 5500000,
            image: "https://via.placeholder.com/400x250?text=Villa+Madurai"
        },
        {
            id: 2,
            title: "Apartment in Karaikudi",
            city: "karaikudi",
            type: "apartment",
            transaction: "rent",
            price: 15000,
            image: "https://via.placeholder.com/400x250?text=Apartment+Karaikudi"
        },
        {
            id: 3,
            title: "Commercial Plot in Paramakudi",
            city: "paramakudi",
            type: "plot",
            transaction: "lease",
            price: 2000000,
            image: "https://via.placeholder.com/400x250?text=Plot+Paramakudi"
        }
    ];

    // Filter properties based on form inputs
    const results = properties.filter(p => {
        return (!keyword || p.title.toLowerCase().includes(keyword) || p.city.includes(keyword)) &&
               (!type || p.type === type) &&
               (!transaction || p.transaction === transaction) &&
               (!budget || p.price <= budget);
    });

    // Display results
    const container = document.getElementById('propertyResults');
    container.innerHTML = '';

    if(results.length === 0){
        container.innerHTML = '<p>No properties found. Try adjusting your search.</p>';
        return;
    }

    results.forEach(p => {
        const card = document.createElement('div');
        card.className = 'property-card';
        card.innerHTML = `
            <img src="${p.image}" alt="${p.title}">
            <div class="property-info">
                <h3>${p.title}</h3>
                <p>Type: ${p.type.charAt(0).toUpperCase() + p.type.slice(1)}</p>
                <p>Transaction: ${p.transaction.charAt(0).toUpperCase() + p.transaction.slice(1)}</p>
                <p>Price: ₹${p.price.toLocaleString()}</p>
                <a href="details/${p.id}" class="btn-primary">View Details</a>
            </div>
        `;
        container.appendChild(card);
    });
});
