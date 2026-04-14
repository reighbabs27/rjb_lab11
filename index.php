<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CinePlus - Movie Search Engine</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #1e293b;
      --secondary-color: #334155;
      --accent-color: #f59e0b;
      --background-color: #0f172a;
      --card-background: #1e293b;
      --text-color: #f1f5f9;
      --text-muted: #94a3b8;
      --border-color: #334155;
      --hover-color: #f59e0b;
      --font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      --border-radius: 16px;
      --shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      --transition: all 0.3s ease;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: var(--font-family);
      background: var(--background-color);
      color: var(--text-color);
      line-height: 1.6;
      min-height: 100vh;
    }

    .page {
      max-width: 1400px;
      margin: 0 auto;
      padding: 40px 20px;
    }

    header {
      text-align: center;
      margin-bottom: 50px;
    }

    .title-group h1 {
      font-size: clamp(3rem, 5vw, 4.5rem);
      font-weight: 800;
      letter-spacing: -0.05em;
      background: linear-gradient(135deg, var(--accent-color), #fbbf24);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 16px;
      text-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
    }

    .title-group p {
      font-size: 1.25rem;
      color: var(--text-muted);
      max-width: 600px;
      margin: 0 auto;
      font-weight: 400;
      line-height: 1.7;
    }

    .search-section {
      background: var(--card-background);
      border-radius: var(--border-radius);
      padding: 48px 32px;
      margin-bottom: 60px;
      box-shadow: var(--shadow);
      border: 1px solid var(--border-color);
      text-align: center;
    }

    .search-section h2 {
      font-size: 2rem;
      font-weight: 700;
      color: var(--text-color);
      margin-bottom: 24px;
      letter-spacing: -0.025em;
    }

    .search-form {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
      max-width: 800px;
      margin: 0 auto;
    }

    .search-input {
      flex: 1;
      min-width: 300px;
      border: 2px solid var(--border-color);
      border-radius: var(--border-radius);
      padding: 16px 20px;
      font-size: 1.125rem;
      background: var(--background-color);
      color: var(--text-color);
      outline: none;
      transition: var(--transition);
      font-weight: 500;
    }

    .search-input:focus {
      border-color: var(--accent-color);
      box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }

    .search-input::placeholder {
      color: var(--text-muted);
      font-weight: 400;
    }

    .search-button {
      background: var(--accent-color);
      color: var(--primary-color);
      border: none;
      border-radius: var(--border-radius);
      padding: 16px 32px;
      font-size: 1.125rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      text-transform: uppercase;
      letter-spacing: 0.05em;
      box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .search-button:hover {
      background: #fbbf24;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    }

    .movies-section {
      margin-top: 60px;
    }

    .movies-section h2 {
      font-size: 2.5rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 40px;
      color: var(--text-color);
      letter-spacing: -0.03em;
    }

    .movies-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 32px;
      align-items: start;
    }

    .movies-grid.search-results .movie-image {
      height: 190px;
      width: 100%;
      object-fit: cover;
    }

    .movie-card {
      background: var(--card-background);
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: var(--shadow);
      border: 1px solid var(--border-color);
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .movie-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
      border-color: var(--accent-color);
    }

    .movie-image {
      width: 100%;
      aspect-ratio: 16 / 9;
      object-fit: cover;
      background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
      border-bottom: 1px solid var(--border-color);
    }

    .movie-details {
      padding: 24px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
      gap: 16px;
    }

    .movie-title {
      font-size: 1.375rem;
      font-weight: 700;
      line-height: 1.3;
      color: var(--text-color);
      margin: 0;
      letter-spacing: -0.025em;
    }

    .movie-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      align-items: center;
      margin-top: 4px;
    }

    .movie-meta span {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: rgba(255,255,255,0.05);
      color: var(--text-muted);
      border-radius: 999px;
      padding: 8px 14px;
      font-size: 0.875rem;
      font-weight: 500;
      border: 1px solid rgba(255,255,255,0.08);
      min-width: fit-content;
      letter-spacing: 0.02em;
    }

    .movie-overview {
      font-size: 1rem;
      line-height: 1.6;
      color: var(--text-muted);
      margin: 0;
      flex-grow: 1;
      display: -webkit-box;
      -webkit-line-clamp: 4;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    #search-stats p {
      margin: 0;
      color: var(--text-muted);
      font-size: 0.95rem;
      text-align: center;
    }

    .footer {
      margin-top: 80px;
      text-align: center;
      color: var(--text-muted);
      font-size: 1rem;
      font-weight: 400;
    }

    @media (max-width: 1024px) {
      .movies-grid {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
      }
    }

    @media (max-width: 768px) {
      .page {
        padding: 20px 16px;
      }

      .title-group h1 {
        font-size: 2.5rem;
      }

      .search-section {
        padding: 32px 20px;
      }

      .search-form {
        flex-direction: column;
        gap: 12px;
      }

      .search-input {
        min-width: auto;
        width: 100%;
      }

      .movies-section h2 {
        font-size: 2rem;
      }

      .movie-details {
        padding: 20px;
      }

      .movie-title {
        font-size: 1.25rem;
      }
    }

    @media (max-width: 480px) {
      .title-group h1 {
        font-size: 2rem;
      }

      .search-section h2 {
        font-size: 1.5rem;
      }

      .movies-grid {
        grid-template-columns: 1fr;
      }
    }
    #search-stats p {
      margin: 0;
      color: var(--text-muted);
      font-size: 0.95rem;
    }

  </style>
</head>
<body>
  <div class="page">
    <header>
      <div class="title-group">
        <h1>CinePlus</h1>
        <p>Discover and search for movies from our extensive database. Explore detailed information, posters, and ratings all in one place.</p>
      </div>
    </header>

    <section class="search-section">
      <h2>Search Movies</h2>
      <form class="search-form" action="#search-results" method="get">
        <input type="text" name="q" class="search-input" placeholder="Search by title, overview, or genre..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
        <button type="submit" class="search-button">Search</button>
      </form>
    </section>

    <section id="search-results">
      <?php
      $servername = "localhost";
      $username = "root";
      $password = "";
      $dbname = "rjb_lab11";

      $conn = new mysqli($servername, $username, $password, $dbname);
      if ($conn->connect_error) {
        echo '<p>Database connection failed.</p>';
        exit;
      }

      $query = $_GET['q'] ?? '';
      if (!empty($query)) {
        echo '<div class="movies-section">';
        echo '<h2>Search Results for "' . htmlspecialchars($query) . '"</h2>';
        echo '<div id="search-stats"></div>';
        echo '<div class="movies-grid search-results" id="hits"></div>';
        echo '</div>';
      } else {
        // Show all movies from DB
        $sql = "SELECT id, title, overview, genre, YEAR(release_date) as release_year, vote_average as rating, poster_url FROM moviedb ORDER BY title ASC LIMIT 50";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          echo '<div class="movies-section">';
          echo '<h2>Featured Movies</h2>';
          echo '<div class="movies-grid">';

          while($row = $result->fetch_assoc()) {
            $poster = !empty($row['poster_url']) ? $row['poster_url'] : 'https://via.placeholder.com/600x338.png?text=No+Poster';
            $genres = !empty($row['genre']) ? $row['genre'] : 'Unknown';
            $rating = !empty($row['rating']) ? $row['rating'] : 'N/A';
            $year = !empty($row['release_year']) ? $row['release_year'] : 'N/A';
            $overview = !empty($row['overview']) ? substr($row['overview'], 0, 150) . '...' : 'No description available.';

            echo '
            <article class="movie-card">
              <img src="' . htmlspecialchars($poster) . '" alt="Poster for ' . htmlspecialchars($row['title']) . '" class="movie-image" loading="lazy" />
              <div class="movie-details">
                <h3 class="movie-title">' . htmlspecialchars($row['title']) . '</h3>
                <div class="movie-meta">
                  <span>Rating: ' . htmlspecialchars($rating) . '</span>
                  <span>Genre: ' . htmlspecialchars($genres) . '</span>
                  <span>Year: ' . htmlspecialchars($year) . '</span>
                </div>
                <p class="movie-overview">' . htmlspecialchars($overview) . '</p>
              </div>
            </article>
            ';
          }

          echo '</div>';
          echo '</div>';
        } else {
          echo '<p>No movies found in the database.</p>';
        }
      }

      $conn->close();
      ?>
    </section>

    <div class="footer">
      <p>Powered by MySQL and Algolia</p>
    </div>
  </div>

  <script>
    const ALGOLIA_APP_ID = '8G25GTST2Y';
    const ALGOLIA_SEARCH_KEY = 'bcd8a508225d800370c758f7d15c6a19';
    const ALGOLIA_INDEX = 'movies';

    function safeText(value) {
      return value ? String(value) : '';
    }

    function getPosterUrl(hit) {
      return hit.poster_url ? hit.poster_url : 'https://via.placeholder.com/600x338.png?text=No+Poster';
    }

    function formatGenres(hit) {
      const genres = hit.genre || [];
      if (Array.isArray(genres)) {
        return genres.join(', ');
      }
      return genres || 'Unknown';
    }

    function renderHit(hit) {
      const title = safeText(hit.title) || 'Movie title unavailable';
      const rating = safeText(hit.rating) || 'N/A';
      const year = safeText(hit.release_year) || 'N/A';
      const overview = safeText(hit.overview) || 'No description available.';
      const poster = getPosterUrl(hit);
      const genres = formatGenres(hit);

      return `
        <article class="movie-card">
          <img src="${poster}" alt="Poster for ${title}" class="movie-image" loading="lazy" />
          <div class="movie-details">
            <h3 class="movie-title">${title}</h3>
            <div class="movie-meta">
              <span>Rating: ${rating}</span>
              <span>Genre: ${genres}</span>
              <span>Year: ${year}</span>
            </div>
            <p class="movie-overview">${overview}</p>
          </div>
        </article>
      `;
    }

    function renderResults(stats, hits) {
      const statsContainer = document.querySelector('#search-stats');
      const hitsContainer = document.querySelector('#hits');
      if (!hitsContainer || !statsContainer) return;

      statsContainer.innerHTML = `<p>${stats.nbHits} result${stats.nbHits === 1 ? '' : 's'} found in ${stats.processingTimeMS}ms</p>`;
      if (!hits.length) {
        hitsContainer.innerHTML = '<div class="empty-state">No movies found. Try another keyword.</div>';
        return;
      }

      hitsContainer.innerHTML = hits.map(renderHit).join('');
    }

    async function searchAlgolia(query) {
      const url = `https://${ALGOLIA_APP_ID}-dsn.algolia.net/1/indexes/${ALGOLIA_INDEX}/query`;
      const response = await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Algolia-API-Key': ALGOLIA_SEARCH_KEY,
          'X-Algolia-Application-Id': ALGOLIA_APP_ID,
        },
        body: JSON.stringify({ query: query, hitsPerPage: 24 }),
      });

      if (!response.ok) {
        const errorText = await response.text();
        console.error('Algolia search error:', response.status, errorText);
        document.querySelector('#hits').innerHTML = '<div class="empty-state">Search failed. Please try again later.</div>';
        return;
      }

      const data = await response.json();
      renderResults(data, data.hits || []);
    }

    document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const query = urlParams.get('q');
      if (query) {
        searchAlgolia(query);
      }
    });
  </script>
</body>
</html>
