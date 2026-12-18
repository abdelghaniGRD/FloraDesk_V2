<?php 
        try{
                $dbhost=getenv("DB_HOST");
                $dbname=getenv("DB_NAME");
                $dbuser = getenv("DB_USER");
                $dbpass = getenv("DB_PASSWORD");

                $pdo = new PDO(
                    "mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
                
                }catch(PDOException $e)
                {
                    echo "Error : " . $e->getMessage() . "<br/>";
                    die();
                }
                
                $stm =$pdo->query("select * from plants");

                $plants=$stm->fetchAll(PDO::FETCH_ASSOC);

                $type=gettype($plants);
        
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
  </head>

  <body
    class="min-h-screen scroll-smooth overflow-x-hidden bg-gray-50 text-gray-800 antialiased"
  >
    <!-- header -->
    <header
      class="w-full min-h-[100px] bg-green-600 flex flex-col items-center gap-4 p-4 lg:flex-row lg:justify-between lg:px-6"
    >

      <div class="text-white font-bold text-[30px]">
        Flora<span class="text-green-400">Desk</span>
      </div>
      <div
        id="kpis"
        class="grid w-full grid-cols-1 gap-2 sm:grid-cols-3 lg:w-auto lg:flex lg:gap-3"
      >
        <div
          class="references min-w-0 rounded-[10px] bg-white p-3 sm:min-w-[150px]"
        >
          <div>
            <p class="text-gray-600">References</p>
            <p id="reference" class="text-green-700 font-bold">100</p>
          </div>
        </div>
        <div class="stock min-w-0 rounded-[10px] bg-white p-3 sm:min-w-[150px]">
          <div>
            <p class="text-gray-600">Stock</p>
            <p id="stock" class="text-green-700 font-bold">287</p>
          </div>
        </div>
        <div
          class="stockValue min-w-0 rounded-[10px] bg-white p-3 sm:min-w-[180px]"
        >
          <div>
            <p class="text-gray-600 whitespace-nowrap">Valeur de Stock (DH)</p>
            <p id="stockValue" class="text-green-700 font-bold">2 928 dh</p>
          </div>
        </div>
      </div>
      <nav aria-label="Navigation principale">
        <ul class="right flex w-full justify-center gap-6 text-white font-medium lg:w-auto">
          <li><a href="#kpis" class="hover:underline focus-visible:underline">KPI's</a></li>
          <li><a href="#menu" class="hover:underline focus-visible:underline">Menu</a></li>
          <li><a href="#meteo" class="hover:underline focus-visible:underline">Meteo</a></li>
        </ul>
      </nav>
    
    </header>
    <!-- search section -->
    <section
      class="mx-auto flex w-full max-w-screen-2xl flex-col gap-3 px-4 py-4 sm:grid sm:grid-cols-2 lg:flex lg:flex-row lg:items-center lg:justify-around"
    >
      <!-- search -->
      <input
        id="search"
        placeholder="Cherche..."
        class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 lg:w-[300px]"
      />

      <!-- category-select -->
      <select
        name="categories"
        id="category-select"
        class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2"
      >
        <option value="" selected>--Please choose an option--</option>
      </select>

      <!-- sorting -->
      <select
        name="sorting"
        id="sorting-select"
        class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2"
      >
        <option value="" selected>--Please choose an option--</option>
        <option value="a-z">nom (A-Z)</option>
        <option value="z-a">nom (Z-A)</option>
        <option value="priceAsc">prix (croissant)</option>
        <option value="priceDesc">prix (décroissant)</option>
        <option value="qty">quantité en stock</option>
      </select>

      <button
        id="btnSearch"
        class="w-full rounded-[10px] bg-green-600 p-2.5 font-medium text-white sm:col-span-2 lg:w-[120px]"
      >
        Cherche
      </button>
    </section>

    <main class="mx-auto grid w-full max-w-screen-2xl grid-cols-1 gap-4 px-4 pb-6 lg:grid-cols-[minmax(280px,360px)_minmax(0,1fr)] lg:items-start"
      >

      <div class="flex min-w-0 flex-col gap-4 lg:col-start-1 lg:row-start-1">
        <!-- aside for weather -->
        <aside id="meteo" class="min-w-0 rounded-xl border border-gray-200 p-4">
          <label for="cityInput" class="font-medium"
            >Météo de la pépinière</label
          >
          <div
            class="search-box flex flex-col gap-2 sm:flex-row sm:items-center"
          >
            <input
              class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2.5"
              type="text"
              id="cityInput"
              placeholder="Entrez une ville (ex: Safi, Rabat)..."
            />
            <button
              id="weatherSearch"
              type="button"
              class="mt-2 w-full rounded-[10px] bg-green-600 p-2.5 text-white sm:mt-0 sm:w-auto"
            >
              Rechercher
            </button>
          </div>

          <p
            id="weatherStatus"
            class="mt-4 text-sm text-gray-600"
            role="status"
            aria-live="polite"
          >
            Entrez une ville pour afficher la météo.
          </p>
          <div
            id="weatherResult"
            class="mt-4 hidden flex flex-col gap-3 break-words"
          >
            <h2 id="weatherLocation" class="font-bold"></h2>
            <p>
              <strong>Conditions :</strong>
              <span id="weatherDescription"></span>
            </p>
            <p>
              <strong>Température actuelle :</strong>
              <span id="weatherTemperature"></span>
            </p>
            <p>
              <strong>Vitesse du vent :</strong> <span id="weatherWind"></span>
            </p>
            <p>
              <strong>Précipitations actuelles :</strong>
              <span id="weatherPrecipitation"></span>
            </p>
            <p
              id="weatherAdvice"
              class="rounded-lg bg-green-50 p-3 text-green-800"
            ></p>
          </div>
        </aside>
        <!-- form -->
        <div class="min-w-0 rounded-xl border border-gray-200 p-4">
          <h2 class="font-bold mb-[10px]">Ajouter ou Modifier une Plante :</h2>
          <form class="addForm flex flex-col gap-4">
            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="name" class="sm:w-32 sm:shrink-0">Nom:</label>
              <input
                id="name"
                type="text"
                placeholder="Nom ..."
                aria-describedby="nameError"
                aria-invalid="false"
                class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 sm:flex-1"
              />
            </div>
            <p
              id="nameError"
              class="hidden text-sm text-red-600"
              aria-live="polite"
            ></p>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="sname">Nom scientifique:</label>
              <input
                id="sname"
                type="text"
                placeholder="Nom scintifique..."
                class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 sm:flex-1"
              />
            </div>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="categories-select">Catégorie :</label>
              <select
                id="categories-select"
                aria-describedby="categoryError"
                aria-invalid="false"
              >
                <option value="">Toutes les catégories</option>
              </select>
            </div>
            <p
              id="categoryError"
              class="hidden text-sm text-red-600"
              aria-live="polite"
            ></p>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="exposition">Exposition:</label>
              <input
                id="exposition"
                type="text"
                placeholder="ex.Plein soleil"
                aria-describedby="expositionError"
                aria-invalid="false"
                class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 sm:flex-1"
              />
            </div>
            <p
              id="expositionError"
              class="hidden text-sm text-red-600"
              aria-live="polite"
            ></p>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="watering-select">Arrosage :</label>
              <select id="watering-select">
                <option value="">Tous les types d'arrosage</option>
              </select>
            </div>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="quantity">stock:</label>
              <input
                id="quantity"
                placeholder="quantity ..."
                type="text"
                inputmode="numeric"
                aria-describedby="quantityError"
                aria-invalid="false"
                class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 sm:flex-1"
              />
            </div>
            <p
              id="quantityError"
              class="hidden text-sm text-red-600"
              aria-live="polite"
            ></p>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="price">Prix:</label>
              <input
                id="price"
                type="text"
                placeholder="price ..."
                inputmode="decimal"
                aria-describedby="priceError"
                aria-invalid="false"
                class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 sm:flex-1"
              />
            </div>
            <p
              id="priceError"
              class="hidden text-sm text-red-600"
              aria-live="polite"
            ></p>

            <div
              class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3"
            >
              <label for="url">URL:</label>
              <input
                id="url"
                type="text"
                placeholder="url ..."
                aria-describedby="urlError"
                aria-invalid="false"
                class="w-full min-w-0 rounded-[10px] border border-gray-300 p-2 sm:flex-1"
              />
            </div>
            <p
              id="urlError"
              class="hidden text-sm text-red-600"
              aria-live="polite"
            ></p>

            <div>
              <button
                id="addNew"
                class="w-full rounded-[10px] bg-blue-500 p-2.5 text-white sm:w-auto"
                type="submit"
              >
                Ajouter
              </button>
            </div>
          </form>
        </div>
      </div>
      <!-- list plants section -->
      <section
        id="menu"
        class="plants grid min-w-0 grid-cols-1 gap-4 rounded-xl border border-gray-200 p-3 sm:grid-cols-2 xl:grid-cols-3 lg:col-start-2 lg:row-start-1 lg:p-4"
      >
        
        <?php if(empty($plants)): ?>
          <div class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-emerald-200 bg-emerald-50/40 px-6 py-16 text-center">
            <!-- Plant / Leaf Icon -->
            <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
              <svg xmlns="http://w3.org" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-7m0 0c-3.5 0-6-2.5-6-6 3.5 0 6 2.5 6 6zm0 0c3.5 0 6-2.5 6-6-3.5 0-6 2.5-6 6z" />
              </svg>
            </div>

            <!-- Main Heading -->
            <h3 class="text-lg font-semibold text-gray-800">
              Aucune plante trouvée
            </h3>

            <!-- Description -->
            <p class="mt-1.5 max-w-sm text-sm text-gray-500">
              Aucune plante ne correspond à votre recherche ou votre inventaire est actuellement vide.
            </p>

          </div>

        <?php else: ?>

          <?php foreach ($plants as $plant):?>
            
            <div 
              class="plant min-w-0 overflow-hidden rounded-xl border border-gray-200 p-3 shadow-sm relative" 
              data-id="<?= bin2hex($plant['id']) ?>"
            >
              
              <?php  if( $plant['quantity'] <= 5): ?>
                <div class="absolute top-[245px] right-[16px] text-white bg-red-600 p-[2px] rounded-[10px]">Stock critique</div>
              <?php endif; ?>

              <div class="flex flex-col gap-[10px]">
                <div class="img aspect-[4/3] overflow-hidden rounded-[10px]">
                  <img
                    class="h-full w-full object-cover"
                    src="<?= htmlspecialchars($plant['image']) ?>"
                  />
                </div>
                <p class="font-bold text-[21px]"><?= $plant['name'] ?></p>
                <p class="Plante ornementale"><?= $plant['category']?></p>
                <div class="flex items-center justify-between mt-[10px]">
                  <p class="text-gray-600 font-medium text-[20px]">
                    Prix: <span class="font-bold text-green-700"><?= $plant['price']?> DH</span>
                  </p>
                  <p
                    class="font-medium text-[20px] border-green-300 border-[1px] rounded-[10px] p-[5px]"
                  >
                    <span class="quantity text-green-700 font-medium text-[20px]"><?= $plant['quantity']?></span>
                    OnStock
                  </p>
                </div>
                <div class="mt-[10px] flex justify-around">
                  <button
                    class="Delete text-white p-[10px] bg-red-500 rounded-[10px] w-[120px] font-bold"
                  >
                    Supprimer
                  </button>
                  <button
                    class="Modify text-white p-[10px] bg-blue-500 rounded-[10px] w-[120px] font-bold"
                  >
                    Modifier
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?> 
        
        <?php endif;?>
      </section>
    </main>

    <script type="module" src="/js/main.js"></script>

  </body>
  
</html>