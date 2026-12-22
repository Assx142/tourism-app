<?php
/**
 * Контроллер «Тур» — обрабатывает запросы CRUD, бизнес-логику,
 * фильтр по стране и механизм сессий (недавно просмотренные).
 */
class TourController extends Controller
{
    private Tour $tour;

    public function __construct()
    {
        $this->tour = new Tour();
    }

    /**
     * Список туров с фильтром по стране и применением бизнес-логики.
     * URL: /tour/list?country_id=N
     */
    public function list(): void
    {
        $countryId = (int)($_GET['country_id'] ?? 0);
        $countries = $this->tour->getAllCountries();

        // Получаем все туры с названием страны
        $tours = $this->tour->getWithCountry($countryId);

        // Функция высшего порядка (callback) применяется к каждому туру,
        // обогащая его расчётом стоимости по типу питания.
        $tours = Tour::mapTours($tours, [Tour::class, 'enrichTour']);

        // Демонстрация: фильтрация по стране реализована в SQL через WHERE,
        // здесь же покажем сортировку по цене, если запрошено
        $sort = $_GET['sort'] ?? 'default';
        if ($sort === 'price_asc') {
            usort($tours, fn($a, $b) => $a['total_price'] <=> $b['total_price']);
        } elseif ($sort === 'price_desc') {
            usort($tours, fn($a, $b) => $b['total_price'] <=> $a['total_price']);
        } elseif ($sort === 'days_desc') {
            usort($tours, fn($a, $b) => $b['days_count'] <=> $a['days_count']);
        }

        View::render('tour/list', [
            'title'     => 'Список туров',
            'tours'     => $tours,
            'countries' => $countries,
            'countryId' => $countryId,
            'sort'      => $sort,
            'recent'    => $this->recentViewed(),
        ]);
    }

    /**
     * Форма создания тура.
     */
    public function createForm(): void
    {
        View::render('tour/form', [
            'title'       => 'Новый тур',
            'tour'        => null,
            'action'      => '/tour/create',
            'countries'   => $this->tour->getAllCountries(),
            'mealTypes'   => Tour::MEAL_TYPES,
            'errors'      => $_SESSION['flash_errors'] ?? [],
            'old'         => $_SESSION['flash_old'] ?? [],
        ]);
        unset($_SESSION['flash_errors'], $_SESSION['flash_old']);
    }

    /**
     * Обработка создания тура (POST).
     */
    public function create(): void
    {
        $data = $this->validate($_POST);
        if ($data === null) {
            $this->redirect('/tour/create');
        }
        $this->tour->create($data);
        $this->redirect('/tour/list');
    }

    /**
     * Форма редактирования тура.
     */
    public function editForm(int $id): void
    {
        $tour = $this->tour->getById($id);
        if (!$tour) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }

        // Сохраняем в сессию "недавно просмотренные"
        $this->rememberViewed($tour);

        View::render('tour/form', [
            'title'       => 'Редактирование тура',
            'tour'        => $tour,
            'action'      => '/tour/edit/' . $id,
            'countries'   => $this->tour->getAllCountries(),
            'mealTypes'   => Tour::MEAL_TYPES,
            'errors'      => $_SESSION['flash_errors'] ?? [],
            'old'         => $_SESSION['flash_old'] ?? [],
        ]);
        unset($_SESSION['flash_errors'], $_SESSION['flash_old']);
    }

    /**
     * Обработка обновления тура (POST /tour/edit/{id}).
     */
    public function update(int $id): void
    {
        $tour = $this->tour->getById($id);
        if (!$tour) {
            $this->redirect('/tour/list');
        }
        $data = $this->validate($_POST);
        if ($data === null) {
            $this->redirect('/tour/edit/' . $id);
        }
        $this->tour->update($id, $data);
        $this->redirect('/tour/list');
    }

    /**
     * Просмотр одного тура + недавно просмотренные в сессии.
     */
    public function view(int $id): void
    {
        $tour = $this->tour->getById($id);

        if (!$tour) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }

        $tour = Tour::enrichTour($tour);
        $this->rememberViewed($tour);

        $country = $this->tour->getAllCountries();
        $countryMap = Tour::countryMap($country);

        View::render('tour/view', [
            'title'   => $tour['title'],
            'tour'    => $tour,
            'country' => $countryMap[$tour['country_id']] ?? '',
            'recent'  => $this->recentViewed(),
        ]);
    }

    /**
     * Удаление тура.
     */
    public function delete(int $id): void
    {
        $this->tour->delete($id);
        $this->redirect('/tour/list');
    }

    /**
     * Валидация входных данных формы тура.
     * Возвращает подготовленный массив для INSERT/UPDATE или null при ошибке.
     */
    private function validate(array $input): ?array
    {
        $errors = [];
        $data = [];

        $data['title'] = trim($input['title'] ?? '');
        if ($data['title'] === '') {
            $errors['title'] = 'Укажите название тура.';
        }

        $countryId = (int)($input['country_id'] ?? 0);
        if ($countryId <= 0) {
            $errors['country_id'] = 'Выберите страну.';
        }
        $data['country_id'] = $countryId;

        $data['days_count'] = max(1, (int)($input['days_count'] ?? 1));
        $data['persons_count'] = max(1, (int)($input['persons_count'] ?? 1));
        $data['base_price'] = max(0, (float)($input['base_price'] ?? 0));

        $meal = strtoupper(trim($input['meal_type'] ?? 'RO'));
        $data['meal_type'] = isset(Tour::MEAL_TYPES[$meal]) ? $meal : 'RO';

        if ($errors) {
            $_SESSION['flash_errors'] = $errors;
            $_SESSION['flash_old'] = $data;
            return null;
        }
        return $data;
    }

    /**
     * Механизм сессий: запоминаем недавно просмотренные туры.
     */
    private function rememberViewed(array $tour): void
    {
        $recent = $_SESSION['recent_tours'] ?? [];
        // Убираем дубликаты
        $recent = array_filter($recent, fn($t) => $t['id'] != $tour['id']);
        array_unshift($recent, [
            'id'           => (int)$tour['id'],
            'title'        => $tour['title'],
            'meal_type'    => $tour['meal_type'],
            'total_price'  => $tour['total_price'] ?? '',
        ]);
        $_SESSION['recent_tours'] = array_slice($recent, 0, 5);
    }

    /**
     * Возвращает список недавно просмотренных туров из сессии.
     */
    private function recentViewed(): array
    {
        return $_SESSION['recent_tours'] ?? [];
    }
}