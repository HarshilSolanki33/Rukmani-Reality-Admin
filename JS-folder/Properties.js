// Dummy data
const propertiesData = [
  {id:1, name:'Skyline Residency Tower B', type:'3BHK', price:85, size:1450, status:'Available', location:'Alkapuri, Vadodara', img:'skyline.jpg', desc:'Luxury 3BHK with premium amenities'},
  {id:2, name:'Riverfront Villas C3', type:'Villa', price:120, size:2200, status:'Sold', location:'Fatehgunj', img:'villa.jpg'},
  // Add 20+ more dummy properties
];

// DOM elements
const propContainer = document.getElementById('propContainer');
const propCount = document.getElementById('propCount');
const propModalOverlay = document.getElementById('propModalOverlay');
const propForm = document.getElementById('propForm');

// Init
document.addEventListener('DOMContentLoaded', () => {
  renderProperties(propertiesData);
  initEventListeners();
});

function initEventListeners() {
  // Sidebar (same code)
  
  // Add button
  document.getElementById('propAddBtn').onclick = () => openModal(null);
  
  // Filters
  document.getElementById('propStatusFilter').onchange = applyFilters;
  document.getElementById('propTypeFilter').onchange = applyFilters;
  document.getElementById('propPriceFilter').oninput = updatePriceLabel;
  
  // Search
  document.getElementById('propSearchInput').oninput = applyFilters;
  
  // Form submit
  propForm.onsubmit = handleFormSubmit;
  
  // Modal close
  document.getElementById('propModalClose').onclick = closeModal;
  document.getElementById('propCancelBtn').onclick = closeModal;
}

function renderProperties(data) {
  propContainer.innerHTML = data.map(prop => `
    <article class="prop-card" data-id="${prop.id}">
      <div class="prop-card-img" data-img="🏠" style="background-image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=400')"></div>
      <div class="prop-card-body">
        <h4 class="prop-card-title">${prop.name}</h4>
        <div class="prop-card-meta">
          <span>${prop.type} | ${prop.size} sqft</span>
          <span class="prop-card-price">₹${prop.price} Lac</span>
          <span class="prop-status-badge prop-status-${prop.status.toLowerCase()}">${prop.status}</span>
        </div>
        <p>${prop.desc}</p>
        <div class="prop-card-actions">
          <button class="prop-action-btn prop-edit-btn" onclick="editProperty(${prop.id})">Edit</button>
          <button class="prop-action-btn prop-delete-btn" onclick="deleteProperty(${prop.id})">Delete</button>
        </div>
      </div>
    </article>
  `).join('');
  
  propCount.textContent = `${data.length} Properties`;
}

function applyFilters() {
  // Filter logic based on search, status, type, price
  const filtered = propertiesData.filter(prop => /* logic */);
  renderProperties(filtered);
}

function openModal(editProp = null) {
  if (editProp) {
    // Populate form
    document.getElementById('propEditId').value = editProp.id;
    // fill other fields
  } else {
    propForm.reset();
    document.getElementById('propModalTitle').textContent = 'Add New Property';
  }
  propModalOverlay.classList.add('active');
}

function closeModal() {
  propModalOverlay.classList.remove('active');
}

function handleFormSubmit(e) {
  e.preventDefault();
  // Add/Edit logic
  closeModal();
}

// Delete confirmation
function deleteProperty(id) {
  if (confirm('Delete this property?')) {
    // Delete logic
  }
}
