<div id="locationModal" class="modal" >
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Select Delivery Location</h3>

        <div class="select">
            <label for="county">County:</label>
            <select id="county">
                <option value="">-- Select County --</option>
            </select>
        </div>

        <div class="select">
            <label for="area">Area:</label>
            <select id="area">
                <option value="">-- Select Area --</option>
            </select>
        </div>

        <p class="errorMessage"></p>
        <a href="#" class="chooseBtn chooseLocationBtn button" onclick="choosePickupLocation(event)">Choose Location</a>
    </div>
</div>
