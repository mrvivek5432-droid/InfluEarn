<?php
session_start();

// Redirect to login if user is not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InfluEarn Dashboard - Manage Campaigns & Earnings</title>
  
  <!-- Style Sheet -->
  <link rel="stylesheet" href="style.css">
  
  <!-- FontAwesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <style>
    .dashboard-wrapper {
      padding: 140px 0 80px;
      min-height: 100vh;
      position: relative;
    }
    
    .welcome-banner {
      padding: 30px;
      margin-bottom: 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }
    
    .welcome-text h2 {
      font-size: 2.2rem;
      margin-bottom: 8px;
    }
    
    .welcome-text h2 span {
      background: linear-gradient(90deg, var(--secondary-pink), var(--primary-purple));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .welcome-text p {
      font-size: 1rem;
    }
    
    .user-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid var(--border-color);
      padding: 8px 18px;
      border-radius: 30px;
      font-size: 0.9rem;
      font-weight: 600;
    }
    
    .user-badge i {
      color: var(--secondary-pink);
    }
    
    .dashboard-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 40px;
    }
    
    .dashboard-card {
      padding: 30px;
      margin-bottom: 30px;
    }
    
    .dashboard-card h3 {
      font-size: 1.35rem;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid var(--border-color);
      padding-bottom: 12px;
    }
    
    .dashboard-card h3 i {
      color: var(--accent-pink);
    }
    
    /* Interactive Dashboard items */
    .dashboard-form-group {
      margin-bottom: 18px;
    }
    
    .dashboard-form-group label {
      display: block;
      font-size: 0.85rem;
      color: var(--text-secondary);
      margin-bottom: 6px;
      font-weight: 500;
    }
    
    .dashboard-input {
      width: 100%;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--border-color);
      padding: 12px 16px;
      border-radius: 8px;
      color: white;
      font-size: 0.92rem;
      outline: none;
      transition: var(--transition);
    }
    
    .dashboard-input:focus {
      border-color: var(--primary-purple);
    }
    
    /* List styles */
    .dashboard-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    
    .dashboard-list-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 20px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.01);
      border: 1px solid var(--border-color);
    }
    
    .item-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .item-icon {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(138,43,226,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent-pink);
    }
    
    .item-details h4 {
      font-size: 0.92rem;
      margin-bottom: 2px;
    }
    
    .item-details p {
      font-size: 0.75rem;
    }
    
    .item-action-btn {
      background: var(--primary-purple);
      border: none;
      color: white;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
    }
    
    .item-action-btn:hover {
      background: var(--secondary-pink);
      transform: translateY(-1px);
    }
    
    @media (max-width: 992px) {
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- Glow Backgrounds -->
  <div class="bg-glow glow-top-right"></div>
  <div class="bg-glow glow-center-left"></div>
  <div class="grid-bg-overlay"></div>

  <!-- Header Section -->
  <header id="header" class="scrolled">
    <div class="container">
      <div class="nav-wrapper">
        <a href="index.html" class="logo">
          <div class="logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
              <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
            </svg>
          </div>
          <span>InfluEarn</span>
        </a>
        
        <nav>
          <ul class="nav-links">
            <li><a href="index.html" class="nav-link">Home</a></li>
            <li><a href="brands.html" class="nav-link">For Brands</a></li>
            <li><a href="creators.html" class="nav-link">For Creators</a></li>
            <li><a href="pricing.html" class="nav-link">Pricing</a></li>
            <li><a href="resources.html" class="nav-link">Resources</a></li>
          </ul>
        </nav>

        <div class="nav-ctas">
          <span class="user-badge"><i class="fa-solid fa-user-circle"></i> <?php echo htmlspecialchars($username); ?></span>
          <a href="logout.php" class="btn btn-text" style="border: 1px solid var(--border-color); border-radius: 30px;">Logout</a>
        </div>

        <button class="burger-menu" id="burger-menu" aria-label="Toggle Navigation Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Drawer Menu -->
  <div class="mobile-nav" id="mobile-nav">
    <ul class="nav-links">
      <li><a href="index.html" class="nav-link">Home</a></li>
      <li><a href="brands.html" class="nav-link">For Brands</a></li>
      <li><a href="creators.html" class="nav-link">For Creators</a></li>
      <li><a href="pricing.html" class="nav-link">Pricing</a></li>
      <li><a href="resources.html" class="nav-link">Resources</a></li>
    </ul>
    <div class="nav-ctas" style="margin-top: 20px;">
      <span class="user-badge" style="justify-content: center; margin-bottom: 12px;"><i class="fa-solid fa-user-circle"></i> <?php echo htmlspecialchars($username); ?></span>
      <a href="logout.php" class="btn btn-text" style="border: 1px solid var(--border-color); border-radius: 30px; text-align: center;">Logout</a>
    </div>
  </div>

  <!-- Dashboard Main Content -->
  <div class="dashboard-wrapper">
    <div class="container">
      
      <!-- Banner -->
      <div class="welcome-banner glass-card">
        <div class="welcome-text">
          <h2>Welcome, <span><?php echo htmlspecialchars($username); ?></span>!</h2>
          <p>Account level: <strong>Free Partner</strong>. Match rates are optimized and live.</p>
        </div>
        <div class="user-badge" style="background: rgba(138,43,226,0.15); border-color: rgba(138,43,226,0.3); color: var(--accent-pink);">
          <i class="fa-solid fa-award"></i>
          <span><?php echo ucfirst($role); ?> Dashboard</span>
        </div>
      </div>

      <!-- Role-Based Dashboard layout -->
      <?php if ($role === 'brand'): ?>
        
        <!-- Brand Dashboard Layout -->
        <div class="dashboard-grid">
          
          <!-- Column Left -->
          <div>
            <div class="dashboard-card glass-card">
              <h3><i class="fa-solid fa-circle-plus"></i> Launch A Campaign Brief</h3>
              <form onsubmit="event.preventDefault(); alert('Brief successfully submitted to AI matchmaking engine!');">
                <div class="dashboard-form-group">
                  <label>Campaign Title</label>
                  <input type="text" class="dashboard-input" placeholder="e.g. Winter Jacket Launch" required>
                </div>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 18px;">
                  <div>
                    <label>Platform Focus</label>
                    <input type="text" class="dashboard-input" placeholder="e.g. TikTok, Reels" required>
                  </div>
                  <div>
                    <label>Budget Allocation ($)</label>
                    <input type="number" class="dashboard-input" placeholder="e.g. 2500" required>
                  </div>
                </div>
                <div class="dashboard-form-group">
                  <label>Key Requirements & Description</label>
                  <textarea class="dashboard-input" rows="4" placeholder="Brief details, required niche hashtags, post schedule guidelines..." style="resize: vertical; font-family: inherit;" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 12px 24px;">Submit & Find Matches</button>
              </form>
            </div>
          </div>
          
          <!-- Column Right -->
          <div>
            <div class="dashboard-card glass-card">
              <h3><i class="fa-solid fa-users"></i> Matched Creator Leads</h3>
              <div class="dashboard-list">
                <!-- Item 1 -->
                <div class="dashboard-list-item">
                  <div class="item-left">
                    <div class="item-icon"><i class="fa-solid fa-user-astronaut"></i></div>
                    <div class="item-details">
                      <h4>@jessica.style</h4>
                      <p>98% Match • Lifestyle</p>
                    </div>
                  </div>
                  <button class="item-action-btn" onclick="alert('Sending direct partnership invite to @jessica.style...');">Invite</button>
                </div>
                <!-- Item 2 -->
                <div class="dashboard-list-item">
                  <div class="item-left">
                    <div class="item-icon"><i class="fa-solid fa-user-ninja"></i></div>
                    <div class="item-details">
                      <h4>@david.urban</h4>
                      <p>94% Match • Streetwear</p>
                    </div>
                  </div>
                  <button class="item-action-btn" onclick="alert('Sending direct partnership invite to @david.urban...');">Invite</button>
                </div>
                <!-- Item 3 -->
                <div class="dashboard-list-item">
                  <div class="item-left">
                    <div class="item-icon"><i class="fa-solid fa-user"></i></div>
                    <div class="item-details">
                      <h4>@sarah.wander</h4>
                      <p>89% Match • Travel</p>
                    </div>
                  </div>
                  <button class="item-action-btn" onclick="alert('Sending direct partnership invite to @sarah.wander...');">Invite</button>
                </div>
              </div>
            </div>
            
            <div class="dashboard-card glass-card">
              <h3><i class="fa-solid fa-chart-pie"></i> ROI Analytics Summary</h3>
              <div style="text-align: center; padding: 10px 0;">
                <p style="margin-bottom: 20px; font-size: 0.9rem;">You have no campaigns currently active. Submit a brief above to start compiling conversion index graphs.</p>
                <div style="height: 100px; border: 1.5px dashed var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">
                  <span>Graph Preview Grid</span>
                </div>
              </div>
            </div>
          </div>

        </div>

      <?php else: ?>
        
        <!-- Creator Dashboard Layout -->
        <div class="dashboard-grid">
          
          <!-- Column Left -->
          <div>
            <div class="dashboard-card glass-card">
              <h3><i class="fa-solid fa-link"></i> Integrate Social Handles</h3>
              <p style="font-size: 0.88rem; margin-bottom: 20px;">Link your verified API profiles to sync demographic statistics and engagement scores dynamically in your media kit.</p>
              <form onsubmit="event.preventDefault(); alert('Social handle verification request sent successfully!');">
                <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 16px; margin-bottom: 18px;">
                  <div>
                    <label>Social Handle ID</label>
                    <input type="text" class="dashboard-input" placeholder="e.g. @your.handle" required>
                  </div>
                  <div>
                    <label>Platform type</label>
                    <select class="dashboard-input" style="background: var(--bg-cards-solid); border-color: var(--border-color);" required>
                      <option value="instagram">Instagram</option>
                      <option value="tiktok">TikTok</option>
                      <option value="youtube">YouTube</option>
                    </select>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Link & Authenticate Profile</button>
              </form>
            </div>
            
            <div class="dashboard-card glass-card">
              <h3><i class="fa-solid fa-bullhorn"></i> Campaign Invitations</h3>
              <div class="dashboard-list">
                <!-- Item 1 -->
                <div class="dashboard-list-item">
                  <div class="item-left">
                    <div class="item-icon"><i class="fa-solid fa-briefcase"></i></div>
                    <div class="item-details">
                      <h4>Aero Athletics - Activewear Launch</h4>
                      <p>1 Reel + 2 Stories • Budget: $1,200 • Match: 98%</p>
                    </div>
                  </div>
                  <button class="item-action-btn" onclick="alert('Sponsorship accepted! Contract budget locked in Escrow. Deliver guidelines loaded.');">Accept</button>
                </div>
                <!-- Item 2 -->
                <div class="dashboard-list-item">
                  <div class="item-left">
                    <div class="item-icon"><i class="fa-solid fa-spray-can-sparkles"></i></div>
                    <div class="item-details">
                      <h4>Vibe Cosmetics - Liquid Powder Review</h4>
                      <p>1 TikTok Post • Budget: $850 • Match: 95%</p>
                    </div>
                  </div>
                  <button class="item-action-btn" onclick="alert('Sponsorship accepted! Contract budget locked in Escrow. Deliver guidelines loaded.');">Accept</button>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Column Right -->
          <div>
            <div class="dashboard-card glass-card">
              <h3><i class="fa-solid fa-wallet"></i> Wallet & Escrow Ledger</h3>
              <div class="dashboard-list">
                <div class="dashboard-list-item" style="padding: 12px 16px;">
                  <div>
                    <h5 style="font-size: 0.88rem; margin-bottom: 2px;">Pending Escrow release</h5>
                    <p style="font-size: 0.72rem; color: var(--text-secondary);">Verified post review</p>
                  </div>
                  <span style="font-weight: 700; color: #FFC107;">$850.00</span>
                </div>
                <div class="dashboard-list-item" style="padding: 12px 16px;">
                  <div>
                    <h5 style="font-size: 0.88rem; margin-bottom: 2px;">Available Balance</h5>
                    <p style="font-size: 0.72rem; color: var(--text-secondary);">Direct payout ready</p>
                  </div>
                  <span style="font-weight: 700; color: #00E676;">$1,500.00</span>
                </div>
              </div>
              <button class="btn btn-text" style="width: 100%; border: 1px solid var(--border-color); border-radius: 30px; margin-top: 20px;" onclick="alert('Withdrawal request of $1,500.00 received. Processing payout to your linked account.');">Withdraw to Bank</button>
            </div>
          </div>

        </div>

      <?php endif; ?>

    </div>
  </div>

  <!-- Footer Section -->
  <footer style="margin-top: 60px;">
    <div class="container">
      <div class="footer-bottom">
        <p>&copy; 2026 InfluEarn Inc. All rights reserved.</p>
        <div class="footer-bottom-links">
          <a href="#">Terms of Service</a>
          <a href="#">Privacy Policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- GSAP CDN -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <!-- Main Logic & Animation -->
  <script src="main.js"></script>
</body>
</html>
