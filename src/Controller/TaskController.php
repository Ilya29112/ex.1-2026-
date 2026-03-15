<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\ProductRepository;
use App\Repository\OrderRepository;
use App\Repository\CategoryRepository;
use App\Repository\BrandRepository;
use App\Repository\ReviewRepository;
use App\Repository\AddressRepository;
use App\Repository\RoleRepository;
use App\Repository\DiscountRepository;
use App\Repository\ShipmentRepository;
use App\Repository\StockRepository;
use App\Repository\NewsletterRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TaskController extends AbstractController
{
    private array $repositories;

    public function __construct(
        UserRepository $userRepository,
        ProductRepository $productRepository,
        OrderRepository $orderRepository,
        CategoryRepository $categoryRepository,
        BrandRepository $brandRepository,
        ReviewRepository $reviewRepository,
        AddressRepository $addressRepository,
        RoleRepository $roleRepository,
        DiscountRepository $discountRepository,
        ShipmentRepository $shipmentRepository,
        StockRepository $stockRepository,
        NewsletterRepository $newsletterRepository
    ) {
        $this->repositories = [
            'user' => $userRepository,
            'product' => $productRepository,
            'order' => $orderRepository,
            'category' => $categoryRepository,
            'brand' => $brandRepository,
            'review' => $reviewRepository,
            'address' => $addressRepository,
            'role' => $roleRepository,
            'discount' => $discountRepository,
            'shipment' => $shipmentRepository,
            'stock' => $stockRepository,
            'newsletter' => $newsletterRepository,
        ];
    }

    #[Route('/', name: 'app_tasks')]
    public function index(): Response
    {
        $results = [];
        $errors = [];

        // 1. Список пользователей и количество их заказов
        try {
            $results[1] = $this->repositories['user']->findUsersWithOrderCount();
        } catch (\Exception $e) {
            $errors[1] = $e->getMessage();
        }

        // 2. Все товары с названием категории
        try {
            $results[2] = $this->repositories['product']->findProductsWithCategory();
        } catch (\Exception $e) {
            $errors[2] = $e->getMessage();
        }

        // 3. Пользователи, у которых есть хотя бы один заказ
        try {
            $results[3] = $this->repositories['user']->findUsersWithOrders();
        } catch (\Exception $e) {
            $errors[3] = $e->getMessage();
        }

        // 4. Список заказов с email пользователя
        try {
            $results[4] = $this->repositories['order']->findOrdersWithUserEmail();
        } catch (\Exception $e) {
            $errors[4] = $e->getMessage();
        }

        // 5. Товары и количество отзывов по каждому товару
        try {
            $results[5] = $this->repositories['product']->findProductsWithReviewCount();
        } catch (\Exception $e) {
            $errors[5] = $e->getMessage();
        }

        // 6. Товары, у которых нет отзывов
        try {
            $results[6] = $this->repositories['product']->findProductsWithoutReviews();
        } catch (\Exception $e) {
            $errors[6] = $e->getMessage();
        }

        // 7. Список пользователей и их ролей
        try {
            $results[7] = $this->repositories['user']->findUsersWithRoles();
        } catch (\Exception $e) {
            $errors[7] = $e->getMessage();
        }

        // 8. Заказы, в которых больше одной позиции
        try {
            $results[8] = $this->repositories['order']->findOrdersWithMultipleItems();
        } catch (\Exception $e) {
            $errors[8] = $e->getMessage();
        }

        // 9. Все адреса с названием города и страны
        try {
            $results[9] = $this->repositories['address']->findAddressesWithCityAndCountry();
        } catch (\Exception $e) {
            $errors[9] = $e->getMessage();
        }

        // 10. Список товаров и брендов
        try {
            $results[10] = $this->repositories['product']->findProductsWithBrands();
        } catch (\Exception $e) {
            $errors[10] = $e->getMessage();
        }

        // 11. Количество пользователей
        try {
            $results[11] = $this->repositories['user']->countTotalUsers();
        } catch (\Exception $e) {
            $errors[11] = $e->getMessage();
        }

        // 12. Средняя цена товаров
        try {
            $results[12] = $this->repositories['product']->findAveragePrice();
        } catch (\Exception $e) {
            $errors[12] = $e->getMessage();
        }

        // 13. Количество товаров в каждой категории
        try {
            $results[13] = $this->repositories['category']->findProductCountPerCategory();
        } catch (\Exception $e) {
            $errors[13] = $e->getMessage();
        }

        // 14. Количество заказов у каждого пользователя
        try {
            $results[14] = $this->repositories['user']->findUsersWithOrderCount();
        } catch (\Exception $e) {
            $errors[14] = $e->getMessage();
        }

        // 15. Общая сумма каждого заказа
        try {
            $results[15] = $this->repositories['order']->findOrderTotals();
        } catch (\Exception $e) {
            $errors[15] = $e->getMessage();
        }

        // 16. Максимальная цена товара в каждой категории
        try {
            $results[16] = $this->repositories['category']->findMaxPricePerCategory();
        } catch (\Exception $e) {
            $errors[16] = $e->getMessage();
        }

        // 17. Количество отзывов с рейтингом 5
        try {
            $results[17] = $this->repositories['review']->countFiveStarReviews();
        } catch (\Exception $e) {
            $errors[17] = $e->getMessage();
        }

        // 18. Средний рейтинг по каждому товару
        try {
            $results[18] = $this->repositories['product']->findAverageRatingPerProduct();
        } catch (\Exception $e) {
            $errors[18] = $e->getMessage();
        }

        // 19. Количество товаров у каждого бренда
        try {
            $results[19] = $this->repositories['brand']->findProductCountPerBrand();
        } catch (\Exception $e) {
            $errors[19] = $e->getMessage();
        }

        // 20. Пользователи, у которых больше 2 заказов
        try {
            $results[20] = $this->repositories['user']->findUsersWithMoreThanTwoOrders();
        } catch (\Exception $e) {
            $errors[20] = $e->getMessage();
        }

        // 21. Пользователи, у которых нет заказов
        try {
            $results[21] = $this->repositories['user']->findUsersWithoutOrders();
        } catch (\Exception $e) {
            $errors[21] = $e->getMessage();
        }

        // 22. Товары, которые ни разу не покупались
        try {
            $results[22] = $this->repositories['product']->findProductsNeverOrdered();
        } catch (\Exception $e) {
            $errors[22] = $e->getMessage();
        }

        // 23. Товары без скидок
        try {
            $results[23] = $this->repositories['product']->findProductsWithoutDiscounts();
        } catch (\Exception $e) {
            $errors[23] = $e->getMessage();
        }

        // 24. Категории без товаров
        try {
            $results[24] = $this->repositories['category']->findCategoriesWithoutProducts();
        } catch (\Exception $e) {
            $errors[24] = $e->getMessage();
        }

        // 25. Пользователи без адресов
        try {
            $results[25] = $this->repositories['user']->findUsersWithoutAddresses();
        } catch (\Exception $e) {
            $errors[25] = $e->getMessage();
        }

        // 26. Товары без изображений
        try {
            $results[26] = $this->repositories['product']->findProductsWithoutImages();
        } catch (\Exception $e) {
            $errors[26] = $e->getMessage();
        }

        // 27. Бренды, у которых нет товаров
        try {
            $results[27] = $this->repositories['brand']->findBrandsWithoutProducts();
        } catch (\Exception $e) {
            $errors[27] = $e->getMessage();
        }

        // 28. Заказы без отправки
        try {
            $results[28] = $this->repositories['order']->findOrdersWithoutShipments();
        } catch (\Exception $e) {
            $errors[28] = $e->getMessage();
        }

        // 29. Пользователи без ролей
        try {
            $results[29] = $this->repositories['user']->findUsersWithoutRoles();
        } catch (\Exception $e) {
            $errors[29] = $e->getMessage();
        }

        // 30. Товары, которых нет на складах
        try {
            $results[30] = $this->repositories['product']->findProductsOutOfStock();
        } catch (\Exception $e) {
            $errors[30] = $e->getMessage();
        }

        // 31. Товары дороже средней цены по магазину
        try {
            $results[31] = $this->repositories['product']->findProductsAboveAveragePrice();
        } catch (\Exception $e) {
            $errors[31] = $e->getMessage();
        }

        // 32. Пользователи с количеством заказов больше среднего
        try {
            $results[32] = $this->repositories['user']->findUsersWithAboveAverageOrders();
        } catch (\Exception $e) {
            $errors[32] = $e->getMessage();
        }

        // 33. Заказы с суммой больше средней суммы заказа
        try {
            $results[33] = $this->repositories['order']->findOrdersAboveAverageTotal();
        } catch (\Exception $e) {
            $errors[33] = $e->getMessage();
        }

        // 34. Товары с рейтингом выше среднего
        try {
            $results[34] = $this->repositories['product']->findProductsAboveAverageRating();
        } catch (\Exception $e) {
            $errors[34] = $e->getMessage();
        }

        // 35. Пользователи, сделавшие заказы на сумму > 1000
        try {
            $results[35] = $this->repositories['user']->findUsersWithSpentMoreThan(1000);
        } catch (\Exception $e) {
            $errors[35] = $e->getMessage();
        }

        // 36. Категории, в которых товаров больше среднего количества
        try {
            $results[36] = $this->repositories['category']->findCategoriesWithAboveAverageProducts();
        } catch (\Exception $e) {
            $errors[36] = $e->getMessage();
        }

        // 37. Товары, которые покупались чаще среднего
        try {
            $results[37] = $this->repositories['product']->findProductsOrderedAboveAverage();
        } catch (\Exception $e) {
            $errors[37] = $e->getMessage();
        }

        // 38. Пользователи, у которых есть и заказы, и отзывы
        try {
            $results[38] = $this->repositories['user']->findUsersWithBothOrdersAndReviews();
        } catch (\Exception $e) {
            $errors[38] = $e->getMessage();
        }

        // 39. Бренды, товары которых покупались
        try {
            $results[39] = $this->repositories['brand']->findBrandsWithPurchasedProducts();
        } catch (\Exception $e) {
            $errors[39] = $e->getMessage();
        }

        // 40. Пользователи, которые подписаны хотя бы на одну рассылку
        try {
            $results[40] = $this->repositories['user']->findUsersSubscribedToNewsletters();
        } catch (\Exception $e) {
            $errors[40] = $e->getMessage();
        }

        // 41. Топ-5 самых продаваемых товаров
        try {
            $results[41] = $this->repositories['product']->findTop5BestSelling();
        } catch (\Exception $e) {
            $errors[41] = $e->getMessage();
        }

        // 42. Топ-3 пользователей с наибольшей суммой покупок
        try {
            $results[42] = $this->repositories['user']->findTop3UsersBySpent();
        } catch (\Exception $e) {
            $errors[42] = $e->getMessage();
        }

        // 43. Выручка по каждой категории
        try {
            $results[43] = $this->repositories['category']->findRevenueByCategory();
        } catch (\Exception $e) {
            $errors[43] = $e->getMessage();
        }

        // 44. Выручка по каждому бренду
        try {
            $results[44] = $this->repositories['brand']->findRevenueByBrand();
        } catch (\Exception $e) {
            $errors[44] = $e->getMessage();
        }

        // 45. Самый популярный товар в каждой категории
        try {
            $results[45] = $this->repositories['category']->findMostPopularProductPerCategory();
        } catch (\Exception $e) {
            $errors[45] = $e->getMessage();
        }

        // 46. Пользователи, покупавшие товары минимум из двух категорий
        try {
            $results[46] = $this->repositories['user']->findUsersPurchasedFromMinCategories(2);
        } catch (\Exception $e) {
            $errors[46] = $e->getMessage();
        }

        // 47. Заказы, в которых есть товары со скидкой
        try {
            $results[47] = $this->repositories['order']->findOrdersWithDiscountedProducts();
        } catch (\Exception $e) {
            $errors[47] = $e->getMessage();
        }

        // 48. Пользователи, оставившие отзывы на купленные товары
        try {
            $results[48] = $this->repositories['user']->findUsersWithReviewsOnPurchasedProducts();
        } catch (\Exception $e) {
            $errors[48] = $e->getMessage();
        }

        // 49. Товары, у которых есть и скидки, и отзывы
        try {
            $results[49] = $this->repositories['product']->findProductsWithDiscountsAndReviews();
        } catch (\Exception $e) {
            $errors[49] = $e->getMessage();
        }

        // 50. Список пользователей и количество их заказов (повтор)
        try {
            $results[50] = $this->repositories['user']->findUsersWithOrderCount();
        } catch (\Exception $e) {
            $errors[50] = $e->getMessage();
        }

        return $this->render('tasks/index.html.twig', [
            'results' => $results,
            'errors' => $errors
        ]);
    }
}
