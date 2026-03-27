# Mini eCommerce Full Stack

## Panoramica
Questo progetto implementa un mini eCommerce full stack con:
- **Backend** in **Symfony**
- **Persistenza dati** in **PostgreSQL**
- **Accesso ai dati** tramite **Doctrine ORM**
- **Frontend** in **React + TypeScript**
- **Avvio** tramite **Docker Compose**

L'applicazione permette a un utente guest di:
- visualizzare il catalogo prodotti
- consultare il dettaglio prodotto
- vedere prodotti correlati
- aggiungere prodotti al carrello
- modificare la quantità nel carrello
- rimuovere prodotti dal carrello
- visualizzare il totale aggiornato

---

## Verifica uso ORM
Sì: il backend è stato progettato per usare un **ORM** sul database, nello specifico **Doctrine ORM**.

### Indicatori tecnici della presenza dell'ORM
Nel progetto, se i file sono quelli implementati durante lo sviluppo, l'uso dell'ORM è riconoscibile da questi elementi:

- presenza delle **Entity** Symfony/Doctrine, ad esempio:
    - `Product`
    - `ProductQuantityPrice`
    - `Cart`
    - `CartItem`
- mapping effettuato con **attributi Doctrine** (`#[ORM\Entity]`, `#[ORM\Column]`, `#[ORM\OneToMany]`, `#[ORM\ManyToOne]`, `#[ORM\ManyToMany]`)
- uso di **Repository Doctrine** per la lettura dei dati
- uso di **EntityManagerInterface** per persistere, aggiornare e rimuovere i record
- uso di **Doctrine Migrations** per costruire lo schema del database
- uso di **Doctrine Fixtures** per popolare il database con dati demo

### Cosa significa operativamente
I dati **non vengono gestiti con SQL scritto a mano come approccio principale**, ma tramite:
- entità PHP
- repository
- entity manager
- relazioni ORM

Questo consente:
- maggiore leggibilità
- migliore manutenzione del codice
- relazioni tra tabelle gestite in modo strutturato
- coerenza tra modello applicativo e schema dati

---

## Architettura

### Backend
Stack previsto:
- PHP 8.3+
- Symfony
- Doctrine ORM
- Doctrine Migrations
- PostgreSQL

Responsabilità principali del backend:
- esposizione delle API REST
- gestione logica di pricing
- gestione stock globale
- gestione carrello guest
- controllo della concorrenza sullo stock

### Frontend
Stack previsto:
- React
- TypeScript
- Vite
- TanStack Query
- React Router

Responsabilità principali del frontend:
- visualizzazione catalogo
- visualizzazione dettaglio prodotto
- calcolo visuale del prezzo in base alla quantità selezionata
- gestione carrello
- interazione con API backend

---

## Regole di business implementate

### Pricing
Le regole richieste dal test sono:
- ogni prodotto ha un **prezzo base**
- può avere uno **sconto base opzionale**
    - percentuale
    - valore assoluto
- può avere **prezzi quantità opzionali**
- se esiste un **prezzo quantità valido**, questo ha **priorità** sul prezzo base
- lo **sconto base si applica solo al prezzo base**
- i **prezzi quantità non sono scontati**
- gli **intervalli quantità sono inclusivi**

### Disponibilità e stock
- la disponibilità è **globale**
- quando un prodotto viene aggiunto al carrello, lo stock disponibile viene scalato
- quando la quantità viene ridotta o il prodotto rimosso dal carrello, lo stock viene ripristinato
- la gestione deve impedire overselling in caso di richieste concorrenti

### Utente guest
- il carrello è associato a un **guest token**
- il token viene salvato lato client
- il backend usa il token per risolvere o creare il carrello corretto

---

## API disponibili

### Prodotti
#### `GET /api/products`
Restituisce il catalogo prodotti.

Ogni elemento contiene in genere:
- `id`
- `sku`
- `name`
- `image`
- `price`
- `availableQuantity`

#### `GET /api/products/{id}`
Restituisce il dettaglio prodotto.

Campi rilevanti:
- `id`
- `sku`
- `name`
- `description`
- `image`
- `basePrice`
- `discountType`
- `discountValue`
- `finalBasePrice`
- `availableQuantity`
- `quantityPrices`
- `relatedProducts`

### Carrello
#### `GET /api/cart`
Restituisce il carrello associato al token guest.

#### `POST /api/cart/items`
Aggiunge un prodotto al carrello.

Payload esempio:
```json
{
  "productId": 1,
  "quantity": 2
}
```

#### `PATCH /api/cart/items/{productId}`
Modifica la quantità di un prodotto nel carrello.

Payload esempio:
```json
{
  "quantity": 5
}
```

#### `DELETE /api/cart/items/{productId}`
Rimuove il prodotto dal carrello.

---

## Avvio del progetto

### Requisiti
- Docker
- Docker Compose

### Avvio
Dalla root del progetto:

```bash
docker compose up --build -d
```

Dopo il bootstrap, caricare i dati demo:

```bash
docker compose exec backend php bin/console doctrine:fixtures:load -n
```

### URL applicazione
- Frontend: `http://localhost:5173`
- Backend API: `http://localhost:8000/api/products`

---

## Dati demo
Il database viene popolato con fixture che includono:
- prodotti semplici
- prodotti con sconto percentuale
- prodotti con sconto fisso
- prodotti con prezzi quantità
- prodotti correlati
- almeno un prodotto con stock limitato per test di concorrenza

Esempi di casi significativi:
- prodotto con sconto base percentuale
- prodotto con sconto base assoluto
- prodotto con prezzi quantità `4–5`
- prodotto con prezzi quantità `6+`
- prodotto con stock `1`

---

## Test funzionali consigliati

## 1. Test catalogo prodotti
### Obiettivo
Verificare che il catalogo mostri correttamente i prodotti disponibili.

### Passi
1. Aprire `http://localhost:5173`
2. Verificare che compaia una griglia di prodotti
3. Verificare che ogni card mostri:
    - immagine
    - nome
    - SKU
    - prezzo
    - disponibilità
4. Verificare che il pulsante di aggiunta sia disabilitato per eventuali prodotti esauriti

### Esito atteso
- il catalogo si carica senza errori
- i prodotti sono visibili e navigabili

---

## 2. Test dettaglio prodotto
### Obiettivo
Verificare la pagina di dettaglio prodotto.

### Passi
1. Dal catalogo, cliccare un prodotto
2. Verificare la presenza di:
    - immagine grande
    - nome
    - descrizione
    - SKU
    - disponibilità
    - prezzo
    - input quantità
    - pulsante aggiunta al carrello
3. Verificare la presenza dei prodotti correlati, se previsti

### Esito atteso
- la pagina prodotto si apre correttamente
- il dettaglio è coerente con i dati del backend

---

## 3. Test sconto base percentuale
### Obiettivo
Verificare che lo sconto percentuale venga applicato correttamente.

### Passi
1. Aprire un prodotto con sconto percentuale
2. Verificare che compaiano:
    - prezzo base barrato
    - prezzo finale scontato
    - indicazione dello sconto applicato

### Esito atteso
- il prezzo finale è corretto
- lo sconto è mostrato chiaramente

---

## 4. Test sconto base fisso
### Obiettivo
Verificare che lo sconto fisso venga applicato correttamente.

### Passi
1. Aprire un prodotto con sconto fisso
2. Verificare che il prezzo finale sia inferiore al prezzo base del valore previsto

### Esito atteso
- il prezzo finale corrisponde a `basePrice - discountValue`

---

## 5. Test prezzi quantità
### Obiettivo
Verificare che il prezzo cambi in base alla quantità selezionata.

### Passi
1. Aprire un prodotto con `quantityPrices`
2. Impostare quantità `1`
3. Annotare il prezzo unitario mostrato
4. Impostare quantità `4`
5. Verificare che il prezzo unitario cambi al valore del range `4–5`
6. Impostare quantità `6`
7. Verificare che il prezzo unitario cambi al valore del range `6+`
8. Verificare che anche il totale stimato si aggiorni correttamente

### Esito atteso
- quantità `1` → prezzo base o prezzo base scontato
- quantità `4–5` → prezzo quantità del primo intervallo
- quantità `6+` → prezzo quantità del secondo intervallo
- il prezzo quantità ha priorità sul prezzo base

---

## 6. Test aggiunta al carrello
### Obiettivo
Verificare che un prodotto venga aggiunto correttamente al carrello.

### Passi
1. Aprire un prodotto
2. Selezionare una quantità valida
3. Cliccare su “Aggiungi al carrello”
4. Aprire il carrello

### Esito atteso
- il prodotto compare nel carrello
- la quantità è corretta
- il prezzo unitario è coerente con le regole di pricing
- il totale di riga è corretto

---

## 7. Test aggiornamento quantità nel carrello
### Obiettivo
Verificare che il cambio quantità nel carrello aggiorni il prezzo calcolato e il totale.

### Passi
1. Aggiungere un prodotto con prezzo quantità al carrello
2. Aprire il carrello
3. Cambiare la quantità da `1` a `4`
4. Verificare il cambio di prezzo unitario
5. Cambiare la quantità da `4` a `6`
6. Verificare il nuovo prezzo quantità

### Esito atteso
- il backend ricalcola il prezzo unitario
- il totale riga cambia correttamente
- il totale carrello viene aggiornato

---

## 8. Test rimozione dal carrello
### Obiettivo
Verificare che la rimozione di un prodotto funzioni correttamente.

### Passi
1. Aggiungere un prodotto al carrello
2. Aprire il carrello
3. Cliccare su “Rimuovi”

### Esito atteso
- il prodotto sparisce dal carrello
- il totale viene aggiornato
- lo stock del prodotto viene ripristinato

---

## 9. Test stock limitato
### Obiettivo
Verificare la disponibilità globale del prodotto.

### Passi
1. Aprire un prodotto con stock limitato a `1`
2. Aggiungerlo al carrello
3. Verificare che la disponibilità residua cambi
4. Rimuoverlo dal carrello
5. Verificare che la disponibilità torni disponibile

### Esito atteso
- stock decrementato dopo l’aggiunta
- stock ripristinato dopo la rimozione

---

## 10. Test concorrenza
### Obiettivo
Verificare che due utenti non possano acquistare contemporaneamente l’unica unità disponibile.

### Precondizione
Esiste un prodotto con stock disponibile uguale a `1`.

### Passi
1. Preparare due richieste con token guest diversi
2. Eseguire quasi contemporaneamente due chiamate `POST /api/cart/items` sullo stesso prodotto

### Esempio
```bash
curl -X POST http://localhost:8000/api/cart/items \
  -H "Content-Type: application/json" \
  -H "X-Guest-Token: user-a" \
  -d '{"productId": ID_PRODOTTO, "quantity": 1}'
```

```bash
curl -X POST http://localhost:8000/api/cart/items \
  -H "Content-Type: application/json" \
  -H "X-Guest-Token: user-b" \
  -d '{"productId": ID_PRODOTTO, "quantity": 1}'
```

### Esito atteso
- una richiesta va a buon fine
- l’altra riceve errore di stock insufficiente

---

## 11. Test persistenza carrello guest
### Obiettivo
Verificare che il carrello sia legato al token guest.

### Passi
1. Aggiungere un prodotto al carrello
2. Ricaricare la pagina
3. Verificare che il carrello contenga ancora i prodotti aggiunti

### Esito atteso
- il carrello resta associato al token guest

---

## 12. Test API principali
### Obiettivo
Verificare che le API rispondano correttamente.

### Endpoint da controllare
- `GET /api/products`
- `GET /api/products/{id}`
- `GET /api/cart`
- `POST /api/cart/items`
- `PATCH /api/cart/items/{productId}`
- `DELETE /api/cart/items/{productId}`

### Esito atteso
- risposte JSON coerenti
- codici HTTP corretti
- messaggi di errore sensati in caso di invalidazioni o stock insufficiente

---

## 13. Test Docker
### Obiettivo
Verificare che il progetto sia avviabile con pochi comandi.

### Passi
1. Eseguire:
```bash
docker compose up --build -d
```
2. Caricare le fixture:
```bash
docker compose exec backend php bin/console doctrine:fixtures:load -n
```
3. Aprire frontend e API

### Esito atteso
- tutti i container risultano `Up`
- frontend accessibile su `localhost:5173`
- backend accessibile su `localhost:8000`

---

## Uso di IA
È stato utilizzato supporto IA per:
- generazione iniziale di porzioni di scaffold
- supporto nella revisione del codice 
- supporto uso documentazione 

Le scelte finali, il debugging, la configurazione dell’ambiente, l’integrazione tra frontend e backend e la validazione finale sono state svolte manualmente.
