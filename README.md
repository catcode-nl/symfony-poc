# App
Deze applicatie werkt met ddev.  

Het gaat hierbij om een proof-of-concept opzet, waarbij vooral is gekeken wat er technisch gevraagd is.

## Database populatie
Om de tabelen in je database toe te voegen, en hier data aan toe te voegen:  
```cli
ddev console doctrine:migrations:migrate
ddev console doctrine:fixtures:load
```
## Uitvoeren rest api's
Er zijn 3 rest api's beschikbaar.

### Producten ophalen:
Producten kunnen in json opgehaald worden via:  
GET `https://api.ddev.site/api/products`

### Product toevoegen aan winkelwagen
Om producten toe te voegen aan je winkelwagen kan je de volgens url en data gebruikt:  
POST `https://api.ddev.site/api/cart/add`
```json
{
    "cart_id": "testcartid",
    "product_id": 1,
    "qty": 1
}
```
product_id is het id van een product.  
cart_id kan voor nu een random id zijn, als er nog geen winkelwage bestaat met dit id, dan wordt er eentje aangemaakt met dit id, kan een string zijn.  
qty om aan te geven welke hoeveelheid er aan de winkelwagen toegevoegd moet worden.  

### Alle winkelwagens inzien
Deze call is voornamelijk voor testing en debugging, om te zien dat er inderdaad een winkelwagen is aangemaakt met het juiste aantal producten.  
GET `https://api.ddev.site/api/carts`