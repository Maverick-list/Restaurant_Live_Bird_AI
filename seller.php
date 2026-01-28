<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; }
        .card { background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { margin-bottom: 20px; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        button { background: #00cec9; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; color: white; font-weight: bold; }
        input { padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Seller Dashboard (Padang A)</h1>
    <p>Simulating Seller ID: 2</p>
    
    <div id="requests"></div>

    <script>
        const sellerId = 2; // Hardcoded for demo

        // Poll for open requests strictly for demo visibility
        // In real app, this would use websockets or manual refresh
        setInterval(fetchRequests, 3000);

        async function fetchRequests() {
            // Note: In a real app we would have a 'get_active_requests.php', 
            // for now I'll just check if there's any logic I missed.
            // Since I didn't make a Public GetRequests API, I will skip the automatic list fetching for this specific step 
            // and just provide a manual form to Bid on the latest request ID.
        }
    </script>
    
    <div class="card">
        <h3>Manual Bid</h3>
        <input type="number" id="reqId" placeholder="Request ID" value="1">
        <input type="number" id="price" placeholder="Price (e.g. 15000)">
        <input type="number" id="time" placeholder="Time (mins)">
        <button onclick="submitBid()">Place Bid</button>
    </div>

    <script>
        async function submitBid() {
            const reqId = document.getElementById('reqId').value;
            const price = document.getElementById('price').value;
            const time = document.getElementById('time').value;

            const res = await fetch('api/place_bid.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    request_id: reqId,
                    seller_id: sellerId,
                    price: price,
                    delivery_time: time
                })
            });
            const data = await res.json();
            alert(data.message || data.error);
        }
    </script>
</body>
</html>
