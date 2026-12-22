# GetCooked Test Accounts

Deze file bevat alle test accounts die worden aangemaakt door de database seeder. Gebruik deze credentials om in te loggen en de applicatie te testen.

## Admin Account

**Voor het beheren van recepten en gebruikers**

| Naam | Email | Wachtwoord | Rol | Recepten |
|------|-------|------------|-----|----------|
| Marieke Visser | admin@getcooked.test | admin123 | admin | 0 |

**Wat kun je als admin:**
- Goedkeuren of afkeuren van pending recepten
- Bekijken van alle public recepten
- Gebruikers beheren (indien geïmplementeerd)

---

## Private User Account

**Gebruiker met alleen private recepten**

| Naam | Email | Wachtwoord | Rol | Private Recepten |
|------|-------|------------|-----|------------------|
| Thomas Kuiper | private@getcooked.test | password | user | 5 |

**Private recepten van deze gebruiker:**
1. My Secret Chocolate Cake (geen foto)
2. Grandma's Apple Pie (met foto)
3. Personal Protein Smoothie (geen foto)
4. Quick Garlic Noodles (geen foto)
5. Meal Prep Chicken Bowl (geen foto)

---

## Regular User Accounts

**12 gebruikers die public recepten hebben gemaakt**

| Naam | Email | Wachtwoord | Rol |
|------|-------|------------|-----|
| Lotte van Dijk | user1@getcooked.test | password | user |
| Daan Vermeulen | user2@getcooked.test | password | user |
| Yasmin El Idrissi | user3@getcooked.test | password | user |
| Bram Hoekstra | user4@getcooked.test | password | user |
| Noor Willems | user5@getcooked.test | password | user |
| Mateo Alvarez | user6@getcooked.test | password | user |
| Fleur Jansen | user7@getcooked.test | password | user |
| Tim de Boer | user8@getcooked.test | password | user |
| Aylin Demir | user9@getcooked.test | password | user |
| Ruben Postma | user10@getcooked.test | password | user |
| Sanne Bakker | user11@getcooked.test | password | user |
| Jayden Pinas | user12@getcooked.test | password | user |

---

## Database Statistics

**Na het runnen van de seeder heb je:**

- **Totaal users:** 14 (1 admin + 1 private user + 12 regular users)
- **Totaal recepten:** 32
  - Private: 5 recepten
  - Approved: 18 recepten (zichtbaar voor iedereen)
  - Pending: 6 recepten (wachten op admin goedkeuring)
  - Rejected: 3 recepten (afgekeurd met reden)

**Interacties:**
- ~100-150 likes en dislikes op approved recepten
- Viral recepten (Emily Mariko, Gigi Hadid) hebben 80%+ like ratio
- Andere recepten hebben 70%+ like ratio
- 30-50 saved recipes (favorites) verdeeld over alle users

**Foto's:**
- Alle approved, pending en rejected recepten hebben een foto uit `database/seeders/photos` (bronnen: `CREDITS.md` aldaar)
- Private recepten: 1 met foto, 4 zonder

---

## Recepten Overzicht per Status

### Approved Recepten (18) - Public en zichtbaar

**Viral TikTok/Instagram Hits:**
1. Emily Mariko Salmon Rice Bowl (Japanese, Lunch)
2. Gigi Hadid Vodka Pasta (Italian, Dinner)

**Breakfast:**
3. Fluffy Buttermilk Pancakes (American)
4. Belgian Waffles (Belgian)
5. Eggs Benedict (American)

**Asian Cuisine:**
6. Pad Thai (Thai)
7. Chicken Katsu (Japanese)
8. Thai Green Curry (Thai)
9. Korean Bibimbap (Korean)
10. Kung Pao Chicken (Chinese)

**Mexican Cuisine:**
11. Chicken Enchiladas
12. Loaded Nachos

**Mediterranean:**
13. Classic Greek Salad
14. Spanish Paella

**Vegetarian/Vegan:**
15. Vegan Buddha Bowl (Mediterranean)

**Desserts:**
16. Fudgy Chocolate Brownies (American)
17. Tiramisu (Italian)
18. Matcha Green Tea Cake (Japanese)

### Pending Recepten (6) - Wachten op goedkeuring

1. Birria Tacos (Mexican, Dinner - 3 uur kooktijd!)
2. Shrimp Fried Rice (Chinese, Dinner)
3. French Toast with Berries (French, Breakfast)
4. Caprese Salad (Italian, Salad)
5. Mediterranean Chickpea Bowl (Mediterranean, Lunch)
6. Chicken Dumplings (Chinese, Appetizer)

### Rejected Recepten (3) - Afgekeurd

1. Scrambled Eggs - "Te kort, geen details"
2. Microwave Pizza - "Geen echte kookvaardigheden"
3. Boiled Water - "Dit is geen recept"

---

## Workflow voor Demonstratie

### 1. Database Setup
```bash
php artisan migrate:fresh --seed
```

### 2. Als Admin
1. Login met admin@getcooked.test / admin123
2. Browse door de 18 approved recepten
3. Bekijk de 6 pending recepten (admin panel)
4. Keur recepten goed of af

### 3. Als Private User
1. Login met private@getcooked.test / password
2. Bekijk je 5 private recepten
3. Demonstreer dat deze niet zichtbaar zijn voor anderen

### 4. Als Regular User
1. Login met user1@getcooked.test / password
2. Browse door approved recepten
3. Like/dislike recepten
4. Save favorites
5. Bekijk je eigen recepten

---

## Tips voor Demonstratie

**Best om te tonen:**
1. **Viral recepten** - Emily Mariko Salmon Bowl, Gigi Hadid Pasta - hebben veel likes!
2. **Diverse cuisines** - Laat zien dat je Thai, Japanese, Mexican, Italian, etc. hebt
3. **Pending workflow** - Laat zien hoe admin recepten goedkeurt
4. **Private recepten** - Demonstreer dat private recepten alleen voor de maker zichtbaar zijn
5. **Rejected recepten** - Laat zien waarom recepten worden afgekeurd

**Voor de beste presentatie:**
- De demorecepten hebben al foto's; je hoeft zelf niets te uploaden
- Focus op de recepten met de meeste likes voor je demonstratie

---

## Snelle Login Referentie

| Account Type | Email | Password |
|--------------|-------|----------|
| 🔑 Admin | admin@getcooked.test | admin123 |
| 🔒 Private User | private@getcooked.test | password |
| 👤 Regular Users | user1-12@getcooked.test | password |

Alle wachtwoorden zijn gehasht met bcrypt en veilig opgeslagen in de database.
