<?php declare(strict_types=1);
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../includes/class/Container.php';
require_once __DIR__ . '/../includes/class/SqliteDb.php';
require_once __DIR__ . '/../includes/class/SqliteSchemaConverter.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/modules/storage/storage_functions.php';

/** Mounts RAM cards from the storage of player 1 on server 1, on the real schema. */
final class StorageSlotTest extends TestCase
{
    private const RAM = 5;

    private mixed $originalContainer;
    private string $path;
    private SqliteDb $db;
    private object $server;

    protected function setUp(): void
    {
        global $container;
        $this->originalContainer = $container ?? null;
        $this->path = tempnam(sys_get_temp_dir(), 'sr_storage_');
        $this->db = new SqliteDb($this->path);
        foreach (SqliteSchemaConverter::convertMySqlDump(file_get_contents(__DIR__ . '/../includes/install/DB.sql')) as $statement) {
            $this->db->rawQuery($statement);
        }
        $container = new Container();
        $container->set('db', $this->db);

        // The schema comes with a few parts already.
        $this->db->rawQuery('DELETE FROM server_components');
        $this->db->rawQuery('DELETE FROM storage');
        $this->db->insert('server_components', ['server_id' => 1, 'component_id' => self::RAM, 'damage' => 0]);
        $this->db->insert('storage', ['user_id' => 1, 'component_id' => self::RAM, 'damage' => 10]);
        $this->server = new class {
            public int $server_id = 1;
            public array $server = ['ram_slots' => 2, 'hdd_slots' => 0, 'total_ram' => 256, 'ram_usage' => 0];
            public function recomputeServerResources(): void {}
        };
    }

    protected function tearDown(): void
    {
        global $container;
        $container = $this->originalContainer;
        unset($this->db);
        unlink($this->path);
    }

    /** Mounts the stored card in the picked slot and returns [damage in storage, damage on the server]. */
    private function mount(mixed $slot): array
    {
        $component = fetchComponentFromStorage(1, $this->db->getOne('storage')['storage_id']);
        $picked = handlePickSlotForComponent($this->server, $component, $slot);
        if ($picked) {
            replaceComponentWithComponent($this->server, $component, $picked, 1);
        }
        $damage = fn(string $table) => array_map(fn($row) => (int) $row['damage'], $this->db->get($table));
        $this->assertSame([], $this->db->where('component_id', 0)->get('storage'), 'a blank item in storage');
        return [$damage('storage'), $damage('server_components')];
    }

    public function testAFreeSlotLeavesNothingInStorage(): void
    {
        $this->assertSame([[], [0, 10]], $this->mount('0'));
    }

    public function testAReplacedCardGoesToStorage(): void
    {
        $this->assertSame([[0], [10]], $this->mount($this->db->getOne('server_components')['relation_id']));
    }

    public function testThePlayerPicksTheSlot(): void
    {
        global $container;
        $this->assertSame([[10], [0]], $this->mount(null));
        $this->assertSame(1, $container->tVars['slotsAreAvailable']);
        $this->assertCount(1, $container->tVars['slots']);
    }

    public function testASlotThatIsNotThereIsNotUsed(): void
    {
        $this->assertSame([[10], [0]], $this->mount('999999'));
        $this->server->server['ram_slots'] = 1;
        $this->assertSame([[10], [0]], $this->mount('0'));
    }
}
