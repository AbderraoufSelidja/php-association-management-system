# php-association-management-system

## Project Overview
**El Mountada** is a dynamic web application developed for the **El Mountada Association** to efficiently manage its activities, members, partners, and public interactions.  
Developed as part of the **TDW (Technologies de Développement Web)** module (2024/2025) in the 2CS year at the Higher National School of Computer Science (ESI, ex INI), the project follows the **MVC (Model-View-Controller)** architecture, ensuring a clean separation of concerns between data, business logic, and presentation.

The platform provides:
- A **public interface** for visitors and association members.
- A **dedicated interface** for partners.
- An **administrative dashboard** for managing resources, events, offers, and communications.


## Features

### Public Interface
- **Home Page**
  ![Screenshot 1](./assets/imgs/1.png)  
  ![Screenshot 2](./assets/imgs/2.png)
  ![Screenshot 3](./assets/imgs/3.png)
- **News and Activities**
  ![Screenshot 4](./assets/imgs/4.png)
- **Partners Catalogue**
  - Partners grouped by categories (Hotels, Clinics, Schools, Travel Agencies).
  - Filtering and sorting by city and category.
  ![Screenshot 5](./assets/imgs/5.png)
  ![Screenshot 6](./assets/imgs/6.png)
- **Member Registration**
  - Registration form with personal details and file uploads (photo, ID, payment receipt).
  - Automatic generation of an **electronic membership card** with QR code After admin approval.
  - Membership types with associated benefits.
  - Profile management (edit info, select favorite partners,..).
  - History of donations, volunteering, payments, and received discounts,..
  ![Screenshot 7](./assets/imgs/7.png)
  ![Screenshot 8](./assets/imgs/8.png)
  ![Screenshot 9](./assets/imgs/9.png)
  ![Screenshot 10](./assets/imgs/10.png)
  ![Screenshot 11](./assets/imgs/11.png)
  ![Screenshot 12](./assets/imgs/12.png)
  ![Screenshot 13](./assets/imgs/13.png)
  ![Screenshot 14](./assets/imgs/14.png)
- **Donations & Volunteering**
  - Donations via bank transfer (upload proof).
  ![Screenshot 15](./assets/imgs/15.png)
  
- **Partner Verification**
  - Partner accounts with QR code scanning to verify if a member is active and eligible for specific offers, and to record the benefit usage.
  - Manual member ID verification.
  ![Screenshot 16](./assets/imgs/16.png)
  ![Screenshot 17](./assets/imgs/17.png)

### Administrative Interface
- **Partner Management**
  - edit, delete partners.
  - Set and adjust discounts & benefits for partners.
  - Partner offer statistics(usages).
  ![Screenshot 18](./assets/imgs/18.png)
  ![Screenshot 19](./assets/imgs/19.png)
  ![Screenshot 20](./assets/imgs/20.png)
  ![Screenshot 21](./assets/imgs/21.png)
  ![Screenshot 25](./assets/imgs/25.png)
- **News Management**
  ![Screenshot 22](./assets/imgs/22.png)
- **Member Management**
  - Approve or Reject new memberships.
  - Filter and sort member lists.
  ![Screenshot 23](./assets/imgs/23.png)
  ![Screenshot 24](./assets/imgs/24.png)
- **Donations & Volunteering Management**
  - Validate or Reject new donations.
  ![Screenshot 26](./assets/imgs/26.png)

## Technologies Used
- **Frontend:** HTML5, CSS3, JavaScript, jQuery, AJAX
- **Backend:** PHP (MVC architecture)
- **Database:** MySQL
- **Other Tools:** QR Code generation, file uploads
