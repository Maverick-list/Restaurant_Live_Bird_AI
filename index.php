<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AntiGravity Supreme | Buyers are King 👑</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C5CE7;
            --secondary: #A29BFE;
            --background: #0f0f13;
            --surface: #1e1e24;
            --text-main: #ffffff;
            --text-muted: #b2b2b2;
            --accent: #00cec9;
            --positive: #00b894;
            --warning: #fdcb6e;
            --danger: #e17055;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Header */
        header {
            padding: 15px 25px;
            background: linear-gradient(135deg, rgba(108, 92, 231, 0.15), rgba(30, 30, 36, 0.95));
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }
        .logo { font-weight: 700; font-size: 1.6rem; letter-spacing: -0.5px; }
        .logo span { background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .tagline { font-size: 0.85rem; opacity: 0.8; display: flex; align-items: center; gap: 8px; }
        .tagline .badge { background: var(--accent); color: #000; padding: 3px 8px; border-radius: 12px; font-size: 0.7rem; font-weight: 700; }

        /* Main Container */
        .container {
            display: flex;
            flex: 1;
            height: calc(100vh - 65px);
        }

        /* Chat Section */
        .chat-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.05);
            max-width: 550px;
            background: rgba(15,15,19,0.5);
        }

        .chat-history {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .message {
            max-width: 85%;
            padding: 14px 18px;
            border-radius: 16px;
            font-size: 0.92rem;
            line-height: 1.6;
            animation: fadeIn 0.3s ease;
            white-space: pre-line;
        }
        .message.user {
            align-self: flex-end;
            background: linear-gradient(135deg, var(--primary), #5a4fcf);
            color: white;
            border-bottom-right-radius: 4px;
        }
        .message.system {
            align-self: flex-start;
            background: var(--surface);
            color: var(--text-main);
            border-bottom-left-radius: 4px;
            border: 1px solid rgba(255,255,255,0.08);
        }

        /* Auto-Complete */
        .chat-input-wrapper {
            position: relative;
            padding: 15px 20px;
            background: var(--surface);
        }
        .autocomplete-list {
            position: absolute;
            bottom: 100%;
            left: 20px;
            right: 20px;
            background: #252530;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            max-height: 200px;
            overflow-y: auto;
            display: none;
            z-index: 100;
        }
        .autocomplete-list.active { display: block; }
        .autocomplete-item {
            padding: 12px 16px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            transition: background 0.2s;
        }
        .autocomplete-item:hover { background: rgba(108, 92, 231, 0.2); }
        .autocomplete-item:last-child { border-bottom: none; }
        .autocomplete-item .item-name { font-weight: 500; }
        .autocomplete-item .item-meta { font-size: 0.8rem; color: var(--text-muted); }
        .autocomplete-item .item-price { color: var(--positive); font-weight: 600; }

        .chat-input-row {
            display: flex;
            gap: 10px;
        }
        input[type="text"] {
            flex: 1;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            padding: 14px 20px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s;
        }
        input[type="text"]:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2); }
        input[type="text"]::placeholder { color: rgba(255,255,255,0.4); }
        
        button#send-btn {
            background: linear-gradient(135deg, var(--primary), #5a4fcf);
            border: none;
            color: white;
            padding: 0 28px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.2s;
        }
        button#send-btn:hover { transform: scale(1.05); box-shadow: 0 5px 20px rgba(108, 92, 231, 0.4); }

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }
        .quick-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--text-muted);
            padding: 8px 14px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s;
        }
        .quick-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }

        /* Dashboard Section */
        .dashboard-section {
            flex: 2;
            padding: 25px;
            overflow-y: auto;
            background: linear-gradient(180deg, rgba(15,15,19,0.3) 0%, var(--background) 100%);
        }

        /* Menu Grid (New!) */
        .menu-grid-section {
            margin-bottom: 30px;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        .menu-card {
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 14px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .menu-card:hover { 
            border-color: var(--primary); 
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(108, 92, 231, 0.2);
        }
        .menu-card .vendor-name { 
            font-size: 0.75rem; 
            color: var(--accent); 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .menu-card .item-name { font-weight: 600; font-size: 1rem; margin-bottom: 8px; }
        .menu-card .item-info { display: flex; justify-content: space-between; align-items: center; }
        .menu-card .price { color: var(--positive); font-weight: 700; font-size: 1.1rem; }
        .menu-card .speed { font-size: 0.8rem; color: var(--text-muted); }

        .hero-empty {
            text-align: center;
            padding: 60px 20px;
            opacity: 0.6;
        }
        .hero-empty h2 { font-size: 1.8rem; margin-bottom: 10px; }
        .hero-empty p { color: var(--text-muted); }

        .live-status { display: none; }
        .live-status.active { display: block; }

        .section-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-muted);
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .section-title .live-dot {
            width: 8px; height: 8px;
            background: var(--positive);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        .bids-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .bid-card {
            background: var(--surface);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 20px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            animation: slideUp 0.5s ease;
        }
        .bid-card.top-pick {
            border-color: var(--accent);
            box-shadow: 0 10px 30px -10px rgba(0, 206, 201, 0.3);
        }
        .bid-card.top-pick::before {
            content: '👑 PEMENANG';
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, var(--accent), #00a89d);
            color: #000;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .seller-name { font-size: 1.1rem; font-weight: 600; margin-bottom: 5px; }
        .bid-price { font-size: 2rem; font-weight: 700; color: var(--positive); display: block; margin: 12px 0; }
        .bid-meta { font-size: 0.9rem; color: var(--text-muted); display: flex; align-items: center; gap: 5px; }
        
        /* AI Recommendation Box */
        .ai-viz {
            background: linear-gradient(135deg, rgba(108, 92, 231, 0.15), rgba(162, 155, 254, 0.08));
            border: 1px solid rgba(162, 155, 254, 0.25);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
        }
        .ai-icon {
            width: 45px; height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .ai-text { 
            font-size: 0.95rem; 
            line-height: 1.6; 
            white-space: pre-line;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    </style>
</head>
<body>

    <header>
        <div class="logo">Anti<span>Gravity</span> Supreme</div>
        <div class="tagline">
            <span class="badge">LIVE</span>
            Buyers are King 👑
        </div>
    </header>

    <div class="container">
        <!-- Chat Interface -->
        <div class="chat-section">
            <div class="chat-history" id="chatHistory">
                <div class="message system">Ketik "menu" untuk lihat semua makanan yang tersedia, atau langsung sebutkan apa yang kamu mau!</div>
            </div>
            <div class="chat-input-wrapper">
                <div class="autocomplete-list" id="autocompleteList"></div>
                <div class="chat-input-row">
                    <input type="text" id="chatInput" placeholder="Contoh: mau bakso, nasi rendang, sate ayam..." 
                           onkeyup="handleInput(event)" autocomplete="off">
                    <button id="send-btn" onclick="sendMessage()">Kirim</button>
                </div>
                <div class="quick-actions">
                    <button class="quick-btn" onclick="quickSend('menu')">📋 Lihat Menu</button>
                    <button class="quick-btn" onclick="quickSend('mau bakso')">🍜 Bakso</button>
                    <button class="quick-btn" onclick="quickSend('mau nasi rendang')">🍛 Nasi Rendang</button>
                    <button class="quick-btn" onclick="quickSend('mau sate ayam')">🍢 Sate</button>
                </div>
            </div>
        </div>

        <!-- Dashboard / Visualizer -->
        <div class="dashboard-section">
            <!-- Menu Grid (shows initially) -->
            <div id="menuGridSection" class="menu-grid-section">
                <div class="section-title">📋 Menu Tersedia</div>
                <div class="menu-grid" id="menuGrid">
                    <div class="menu-card" onclick="quickSend('mau nasi rendang')">
                        <div class="vendor-name">Padang A</div>
                        <div class="item-name">Nasi Rendang</div>
                        <div class="item-info">
                            <span class="price">Rp 21.000</span>
                            <span class="speed">⚡ 9 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau ayam pop')">
                        <div class="vendor-name">Padang A</div>
                        <div class="item-name">Ayam Pop</div>
                        <div class="item-info">
                            <span class="price">Rp 25.000</span>
                            <span class="speed">⚡ 9 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau nasi ayam')">
                        <div class="vendor-name">Warteg B</div>
                        <div class="item-name">Nasi Ayam</div>
                        <div class="item-info">
                            <span class="price">Rp 18.000</span>
                            <span class="speed">⚡ 24 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau oreg tempe')">
                        <div class="vendor-name">Warteg B</div>
                        <div class="item-name">Oreg Tempe</div>
                        <div class="item-info">
                            <span class="price">Rp 10.000</span>
                            <span class="speed">⚡ 24 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau sate ayam')">
                        <div class="vendor-name">Sate Cak Jo</div>
                        <div class="item-name">Sate Ayam</div>
                        <div class="item-info">
                            <span class="price">Rp 25.000</span>
                            <span class="speed">⚡ 15 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau bakso')">
                        <div class="vendor-name">Bakso Gila</div>
                        <div class="item-name">Bakso Urat</div>
                        <div class="item-info">
                            <span class="price">Rp 15.000</span>
                            <span class="speed">⚡ 10 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau mie ayam')">
                        <div class="vendor-name">Bakso Gila</div>
                        <div class="item-name">Mie Ayam</div>
                        <div class="item-info">
                            <span class="price">Rp 13.000</span>
                            <span class="speed">⚡ 10 min</span>
                        </div>
                    </div>
                    <div class="menu-card" onclick="quickSend('mau telur dadar')">
                        <div class="vendor-name">Warteg B</div>
                        <div class="item-name">Telur Dadar</div>
                        <div class="item-info">
                            <span class="price">Rp 12.000</span>
                            <span class="speed">⚡ 24 min</span>
                        </div>
                    </div>
                </div>
            </div>

            <div id="liveStatus" class="live-status">
                <div class="ai-viz" id="aiBox" style="display:none;">
                    <div class="ai-icon">🏆</div>
                    <div class="ai-text" id="aiText">Analyzing...</div>
                </div>

                <div class="section-title">
                    <span>🔴 Live Bids <span class="live-dot"></span></span>
                    <span id="countdown">Updating...</span>
                </div>
                
                <div class="bids-grid" id="bidsGrid"></div>
            </div>
        </div>
    </div>

    <script>
        let currentRequestId = null;
        let pollingInterval = null;

        // Menu data for autocomplete
        const menuData = [
            { item: 'Nasi Rendang', vendor: 'Padang A', price: 21000 },
            { item: 'Ayam Pop', vendor: 'Padang A', price: 25000 },
            { item: 'Dendeng', vendor: 'Padang A', price: 27000 },
            { item: 'Nasi Ayam', vendor: 'Warteg B', price: 18000 },
            { item: 'Telur Dadar', vendor: 'Warteg B', price: 12000 },
            { item: 'Oreg Tempe', vendor: 'Warteg B', price: 10000 },
            { item: 'Sate Ayam', vendor: 'Sate Cak Jo', price: 25000 },
            { item: 'Sate Kambing', vendor: 'Sate Cak Jo', price: 40000 },
            { item: 'Bakso Urat', vendor: 'Bakso Gila', price: 15000 },
            { item: 'Mie Ayam', vendor: 'Bakso Gila', price: 13000 },
        ];

        function handleInput(e) {
            if (e.key === 'Enter') {
                sendMessage();
                return;
            }
            
            const input = document.getElementById('chatInput');
            const list = document.getElementById('autocompleteList');
            const query = input.value.toLowerCase().trim();
            
            if (query.length < 2) {
                list.classList.remove('active');
                return;
            }
            
            const matches = menuData.filter(m => 
                m.item.toLowerCase().includes(query) || 
                m.vendor.toLowerCase().includes(query)
            );
            
            if (matches.length > 0) {
                list.innerHTML = matches.map(m => `
                    <div class="autocomplete-item" onclick="selectItem('${m.item}')">
                        <div>
                            <span class="item-name">${m.item}</span>
                            <span class="item-meta"> - ${m.vendor}</span>
                        </div>
                        <span class="item-price">Rp ${m.price.toLocaleString()}</span>
                    </div>
                `).join('');
                list.classList.add('active');
            } else {
                list.classList.remove('active');
            }
        }

        function selectItem(itemName) {
            document.getElementById('chatInput').value = 'mau ' + itemName;
            document.getElementById('autocompleteList').classList.remove('active');
            sendMessage();
        }

        function quickSend(msg) {
            document.getElementById('chatInput').value = msg;
            sendMessage();
        }

        async function sendMessage() {
            const input = document.getElementById('chatInput');
            const msg = input.value.trim();
            if (!msg) return;

            document.getElementById('autocompleteList').classList.remove('active');
            addMessage(msg, 'user');
            input.value = '';
            
            // Hide menu grid, show live status
            document.getElementById('menuGridSection').style.display = 'none';
            document.getElementById('liveStatus').classList.add('active');

            try {
                const response = await fetch('api/create_request.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: msg })
                });
                const data = await response.json();
                
                if (data.success) {
                    const reply = data.parsed_data.reply || 'Processing...';
                    addMessage(reply, 'system');
                    
                    // Only start polling if it's a tender request
                    if (data.is_tender && data.request_id) {
                        currentRequestId = data.request_id;
                        startLiveUpdates();
                        simulateDrops();
                    } else {
                        // For general questions, show menu grid again
                        document.getElementById('menuGridSection').style.display = 'block';
                        document.getElementById('liveStatus').classList.remove('active');
                    }
                } else {
                    addMessage("Error: " + (data.error || 'Unknown error'), 'system');
                }
            } catch (e) {
                addMessage("Network Error - pastikan server berjalan", 'system');
            }
        }

        function addMessage(text, type) {
            const history = document.getElementById('chatHistory');
            const div = document.createElement('div');
            div.className = `message ${type}`;
            div.textContent = text;
            history.appendChild(div);
            history.scrollTop = history.scrollHeight;
        }

        function startLiveUpdates() {
            if (pollingInterval) clearInterval(pollingInterval);
            pollingInterval = setInterval(fetchBids, 2000);
        }

        async function simulateDrops() {
            await fetch('api/simulate_bids.php');
            setTimeout(() => fetch('api/simulate_bids.php'), 2500);
            setTimeout(() => fetch('api/simulate_bids.php'), 5000);
        }

        async function fetchBids() {
            if (!currentRequestId) return;
            
            try {
                const res = await fetch(`api/get_bids.php?request_id=${currentRequestId}`);
                const data = await res.json();
                
                renderBids(data.bids || []);
                
                if (data.recommendation) {
                    document.getElementById('aiBox').style.display = 'flex';
                    document.getElementById('aiText').textContent = data.recommendation;
                }
            } catch (e) {
                console.error('Fetch error:', e);
            }
        }

        function renderBids(bids) {
            const grid = document.getElementById('bidsGrid');
            grid.innerHTML = '';

            bids.forEach((bid, index) => {
                const isTop = index === 0;
                const card = document.createElement('div');
                card.className = `bid-card ${isTop ? 'top-pick' : ''}`;
                card.innerHTML = `
                    <div class="seller-name">${bid.seller_name}</div>
                    <span class="bid-price">Rp ${parseInt(bid.price).toLocaleString()}</span>
                    <div class="bid-meta">
                        <span>⚡ ${bid.delivery_time} mins</span>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        // Hide autocomplete on click outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.chat-input-wrapper')) {
                document.getElementById('autocompleteList').classList.remove('active');
            }
        });
    </script>
</body>
</html>
