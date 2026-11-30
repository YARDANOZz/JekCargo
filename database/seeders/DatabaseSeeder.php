<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\SystemSetting;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $etaService = app(EtaService::class);

        // 1. System Settings
        SystemSetting::set('delay_threshold_hours', 12, 'Deterministic delay threshold in hours');
        SystemSetting::set('group_scenario_name', 'Group A - Southeast Asia to Europe Route', 'UAS Scenario Group');
        SystemSetting::set('company_name', 'JekCargo Global Visibility Platform', 'Company brand');

        // 2. Users (Admin, Operator, Customers)
        $admin = User::firstOrCreate(
            ['email' => 'admin@jekcargo.com'],
            [
                'name' => 'Admin Logistics System',
                'role' => 'admin',
                'company' => 'JekCargo HQ Control',
                'phone' => '+62 21 8899 0001',
                'password' => Hash::make('password123'),
            ]
        );

        $operator = User::firstOrCreate(
            ['email' => 'operator@jekcargo.com'],
            [
                'name' => 'Budi Santoso (Lead Dispatcher)',
                'role' => 'operator',
                'company' => 'JekCargo Operations Terminal',
                'phone' => '+62 811 2233 4455',
                'password' => Hash::make('password123'),
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@jekcargo.com'],
            [
                'name' => 'PT Samudera Perkasa Global',
                'role' => 'customer',
                'company' => 'PT Samudera Perkasa Global',
                'phone' => '+62 812 3456 7890',
                'password' => Hash::make('password123'),
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@jekcargo.com'],
            [
                'name' => 'IndoTextile Trading Ltd',
                'role' => 'customer',
                'company' => 'IndoTextile Trading Ltd',
                'phone' => '+62 813 9988 7766',
                'password' => Hash::make('password123'),
            ]
        );

        // 3. Carriers
        $maersk = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MAEU',
            'contact_email' => 'support@maersk.com',
            'phone' => '+45 3363 3363',
            'carrier_type' => 'SEA',
            'is_active' => true,
        ]);

        $dhl = Carrier::create([
            'name' => 'DHL Global Forwarding',
            'code' => 'DHLA',
            'contact_email' => 'freight@dhl.com',
            'phone' => '+49 228 1820',
            'carrier_type' => 'MULTIMODAL',
            'is_active' => true,
        ]);

        $evergreen = Carrier::create([
            'name' => 'Evergreen Marine',
            'code' => 'EGLV',
            'contact_email' => 'service@evergreen-marine.com',
            'phone' => '+886 2 2501 1466',
            'carrier_type' => 'SEA',
            'is_active' => true,
        ]);

        $one = Carrier::create([
            'name' => 'Ocean Network Express (ONE)',
            'code' => 'ONEY',
            'contact_email' => 'cargo@one-line.com',
            'phone' => '+65 6890 1000',
            'carrier_type' => 'SEA',
            'is_active' => true,
        ]);

        $garuda = Carrier::create([
            'name' => 'Garuda Cargo International',
            'code' => 'GIA',
            'contact_email' => 'cargo@garuda-indonesia.com',
            'phone' => '+62 21 2351 9999',
            'carrier_type' => 'AIR',
            'is_active' => true,
        ]);

        $meratus = Carrier::create([
            'name' => 'Meratus Line',
            'code' => 'MRTU',
            'contact_email' => 'cs@meratusline.com',
            'phone' => '+62 31 329 1111',
            'carrier_type' => 'SEA',
            'is_active' => true,
        ]);

        // 4. Locations
        $locJkt = Location::create([
            'code' => 'IDJKT',
            'name' => 'Port of Tanjung Priok',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1018000,
            'longitude' => 106.8827000,
            'type' => 'PORT',
            'address' => 'Jl. Raya Pelabuhan, Tanjung Priok, Jakarta Utara',
        ]);

        $locSub = Location::create([
            'code' => 'IDSUB',
            'name' => 'Port of Tanjung Perak',
            'city' => 'Surabaya',
            'country' => 'Indonesia',
            'latitude' => -7.1983000,
            'longitude' => 112.7336000,
            'type' => 'PORT',
            'address' => 'Jl. Tanjung Perak Timur, Surabaya, Jawa Timur',
        ]);

        $locSin = Location::create([
            'code' => 'SGSIN',
            'name' => 'Port of Singapore Terminal',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.2644000,
            'longitude' => 103.8222000,
            'type' => 'PORT',
            'address' => 'Keppel Terminal, Harbour Drive, Singapore',
        ]);

        $locRtm = Location::create([
            'code' => 'NLRTM',
            'name' => 'Port of Rotterdam (Maasvlakte)',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9244000,
            'longitude' => 4.4777000,
            'type' => 'PORT',
            'address' => 'Maasvlakte 2, Rotterdam Harbor, Netherlands',
        ]);

        $locSha = Location::create([
            'code' => 'CNSHA',
            'name' => 'Port of Shanghai (Yangshan)',
            'city' => 'Shanghai',
            'country' => 'China',
            'latitude' => 31.2304000,
            'longitude' => 121.4737000,
            'type' => 'PORT',
            'address' => 'Yangshan Deepwater Port, Shanghai, China',
        ]);

        $locLax = Location::create([
            'code' => 'USLAX',
            'name' => 'Port of Los Angeles',
            'city' => 'Los Angeles',
            'country' => 'United States',
            'latitude' => 33.7432000,
            'longitude' => -118.2673000,
            'type' => 'PORT',
            'address' => 'San Pedro Bay, Los Angeles, CA, USA',
        ]);

        $locSyd = Location::create([
            'code' => 'AUSYD',
            'name' => 'Port Botany',
            'city' => 'Sydney',
            'country' => 'Australia',
            'latitude' => -33.8688000,
            'longitude' => 151.2093000,
            'type' => 'PORT',
            'address' => 'Port Botany Terminal, Sydney NSW, Australia',
        ]);

        $locCgk = Location::create([
            'code' => 'IDCGK',
            'name' => 'Soekarno-Hatta Cargo Hub',
            'city' => 'Tangerang',
            'country' => 'Indonesia',
            'latitude' => -6.1256000,
            'longitude' => 106.6559000,
            'type' => 'AIRPORT',
            'address' => 'Cargo Village, Soekarno-Hatta International Airport',
        ]);

        // 5. Create Realistic Seed Shipments

        // Shipment 1: In-Transit (Southeast Asia -> Europe: Jakarta to Rotterdam) with customs hold exception
        $s1 = Shipment::create([
            'shipment_number' => 'JKC-2024-001',
            'user_id' => $customer1->id,
            'carrier_id' => $maersk->id,
            'origin_location_id' => $locJkt->id,
            'destination_location_id' => $locRtm->id,
            'current_location_id' => $locSin->id,
            'cargo_type' => 'CONTAINER_FCL',
            'weight_kg' => 24500.0,
            'volume_cbm' => 68.0,
            'expected_departure' => Carbon::now()->subDays(6),
            'expected_arrival' => Carbon::now()->addDays(8),
            'estimated_arrival' => Carbon::now()->addDays(9)->addHours(4), // 28 hours delayed!
            'actual_departure' => Carbon::now()->subDays(6)->addHours(2),
            'current_status' => Shipment::STATUS_EXCEPTION,
            'is_delayed' => true,
            'delay_hours' => 28.0,
            'delay_severity' => 'HIGH',
            'delay_reason' => 'Vessel held for customs inspection at Singapore transshipment hub.',
            'notes' => 'Priority European electronics cargo. Requires temperature monitoring.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s1->id,
            'item_name' => 'Industrial Lithium Battery Packs',
            'quantity' => 120,
            'weight_kg' => 14000.0,
            'volume_cbm' => 38.0,
            'hs_code' => '8507.60',
            'description' => 'UN 3480 Class 9 Dangerous Goods properly packaged.',
        ]);
        ShipmentItem::create([
            'shipment_id' => $s1->id,
            'item_name' => 'Microcontroller IC Modules',
            'quantity' => 50000,
            'weight_kg' => 10500.0,
            'volume_cbm' => 30.0,
            'hs_code' => '8542.31',
            'description' => 'Precision semiconductors on anti-static reels.',
        ]);

        // Tracking events for S1
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'STATUS_CHANGE',
            'status' => 'BOOKED',
            'location_name' => 'Port of Tanjung Priok, Jakarta',
            'latitude' => -6.1018,
            'longitude' => 106.8827,
            'event_time' => Carbon::now()->subDays(7),
            'description' => 'Booking confirmed with Maersk Line on vessel Maersk Mc-Kinney Moller.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'DEPARTURE',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Tanjung Priok, Jakarta',
            'latitude' => -6.1018,
            'longitude' => 106.8827,
            'event_time' => Carbon::now()->subDays(6)->addHours(2),
            'description' => 'Container loaded on feeder vessel. Departed Jakarta for Singapore transshipment.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'CHECKPOINT',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Malacca Strait Transit Point',
            'latitude' => 1.8500,
            'longitude' => 102.5000,
            'event_time' => Carbon::now()->subDays(4),
            'description' => 'Vessel traversing Malacca Strait lane. Speed 18.5 knots.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'ARRIVAL',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Singapore Terminal',
            'latitude' => 1.2644,
            'longitude' => 103.8222,
            'event_time' => Carbon::now()->subDays(2),
            'description' => 'Arrived at Singapore Pasir Panjang terminal for mother vessel connection.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'event_type' => 'EXCEPTION',
            'status' => 'EXCEPTION',
            'location_name' => 'Singapore Customs Clearance Inspection Yard',
            'latitude' => 1.2650,
            'longitude' => 103.8230,
            'event_time' => Carbon::now()->subDays(1),
            'description' => 'Customs hold initiated: physical inspection requested on lithium battery packaging certificates.',
            'created_by_user_id' => $operator->id,
        ]);

        // Exception on S1
        ShipmentException::create([
            'shipment_id' => $s1->id,
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'OPEN',
            'description' => 'Customs authorities in Singapore requested DG certificate re-verification prior to loading onto westbound vessel.',
            'detected_at' => Carbon::now()->subDays(1),
            'reported_by_user_id' => $operator->id,
        ]);

        // Shipment 2: Delivered on time (Jakarta to Shanghai)
        $s2 = Shipment::create([
            'shipment_number' => 'JKC-2024-002',
            'user_id' => $customer1->id,
            'carrier_id' => $one->id,
            'origin_location_id' => $locJkt->id,
            'destination_location_id' => $locSha->id,
            'current_location_id' => $locSha->id,
            'cargo_type' => 'CONTAINER_FCL',
            'weight_kg' => 28000.0,
            'volume_cbm' => 65.0,
            'expected_departure' => Carbon::now()->subDays(12),
            'expected_arrival' => Carbon::now()->subDays(2),
            'estimated_arrival' => Carbon::now()->subDays(2)->subHours(3),
            'actual_departure' => Carbon::now()->subDays(12),
            'actual_arrival' => Carbon::now()->subDays(2)->subHours(4),
            'current_status' => Shipment::STATUS_DELIVERED,
            'is_delayed' => false,
            'delay_hours' => 0.0,
            'delay_severity' => 'NONE',
            'notes' => 'Agricultural rubber export. Successfully cleared and received by consignee.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s2->id,
            'item_name' => 'Natural Rubber Bales (SIR 20)',
            'quantity' => 1000,
            'weight_kg' => 28000.0,
            'volume_cbm' => 65.0,
            'hs_code' => '4001.22',
            'description' => 'Indonesian certified standard natural rubber.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'event_type' => 'DEPARTURE',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Tanjung Priok, Jakarta',
            'latitude' => -6.1018,
            'longitude' => 106.8827,
            'event_time' => Carbon::now()->subDays(12),
            'description' => 'Container loaded and vessel departed Jakarta.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'event_type' => 'CHECKPOINT',
            'status' => 'IN_TRANSIT',
            'location_name' => 'South China Sea Waypoint',
            'latitude' => 14.5000,
            'longitude' => 114.2000,
            'event_time' => Carbon::now()->subDays(7),
            'description' => 'Navigating clear waters at 19 knots.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'event_type' => 'ARRIVAL',
            'status' => 'DELIVERED',
            'location_name' => 'Port of Shanghai (Yangshan)',
            'latitude' => 31.2304,
            'longitude' => 121.4737,
            'event_time' => Carbon::now()->subDays(2)->subHours(4),
            'description' => 'Vessel berthed, container offloaded and gate-out completed to consignee.',
            'created_by_user_id' => $operator->id,
        ]);

        // Shipment 3: In Transit (Surabaya to Los Angeles, Group B Asia -> North America with resolved weather delay)
        $s3 = Shipment::create([
            'shipment_number' => 'JKC-2024-003',
            'user_id' => $customer2->id,
            'carrier_id' => $evergreen->id,
            'origin_location_id' => $locSub->id,
            'destination_location_id' => $locLax->id,
            'current_location_id' => $locSha->id,
            'cargo_type' => 'CONTAINER_FCL',
            'weight_kg' => 18500.0,
            'volume_cbm' => 72.0,
            'expected_departure' => Carbon::now()->subDays(8),
            'expected_arrival' => Carbon::now()->addDays(10),
            'estimated_arrival' => Carbon::now()->addDays(10)->addHours(14), // 14 hours delayed (MEDIUM)
            'actual_departure' => Carbon::now()->subDays(8),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 14.0,
            'delay_severity' => 'MEDIUM',
            'delay_reason' => 'Rough sea conditions and detour around typhoon zone in North Pacific.',
            'notes' => 'Textile and apparel export destined for retail distribution centers in California.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s3->id,
            'item_name' => 'Premium Cotton Finished Garments',
            'quantity' => 15000,
            'weight_kg' => 18500.0,
            'volume_cbm' => 72.0,
            'hs_code' => '6109.10',
            'description' => 'Cartons in hanging garment dry container.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'event_type' => 'DEPARTURE',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Tanjung Perak, Surabaya',
            'latitude' => -7.1983,
            'longitude' => 112.7336,
            'event_time' => Carbon::now()->subDays(8),
            'description' => 'Departed Surabaya harbor aboard Evergreen Ever Forward.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'event_type' => 'CHECKPOINT',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Shanghai (Yangshan)',
            'latitude' => 31.2304,
            'longitude' => 121.4737,
            'event_time' => Carbon::now()->subDays(3),
            'description' => 'Transshipment bunkering completed. Proceeding to Trans-Pacific route.',
            'created_by_user_id' => $operator->id,
        ]);

        ShipmentException::create([
            'shipment_id' => $s3->id,
            'exception_type' => 'WEATHER_DELAY',
            'severity' => 'MEDIUM',
            'status' => 'RESOLVED',
            'description' => 'Typhoon alert required 14-hour southern rerouting. Safe speed maintained.',
            'detected_at' => Carbon::now()->subDays(4),
            'resolved_at' => Carbon::now()->subDays(2),
            'resolution_notes' => 'Vessel completed bypass maneuver. Normal cruising resumed towards US West Coast.',
            'reported_by_user_id' => $operator->id,
        ]);

        // Shipment 4: In Transit (Jakarta to Sydney, Group C Southeast Asia -> Australia)
        $s4 = Shipment::create([
            'shipment_number' => 'JKC-2024-004',
            'user_id' => $customer2->id,
            'carrier_id' => $meratus->id,
            'origin_location_id' => $locJkt->id,
            'destination_location_id' => $locSyd->id,
            'current_location_id' => $locSub->id,
            'cargo_type' => 'CONTAINER_LCL',
            'weight_kg' => 9200.0,
            'volume_cbm' => 25.0,
            'expected_departure' => Carbon::now()->subDays(4),
            'expected_arrival' => Carbon::now()->addDays(7),
            'estimated_arrival' => Carbon::now()->addDays(7)->addHours(4),
            'actual_departure' => Carbon::now()->subDays(4),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 4.0,
            'delay_severity' => 'LOW',
            'delay_reason' => 'Port congestion during Surabaya intermediate loading.',
            'notes' => 'Specialized automotive spare parts and machinery.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s4->id,
            'item_name' => 'Automotive Brake Calipers & Rotors',
            'quantity' => 450,
            'weight_kg' => 9200.0,
            'volume_cbm' => 25.0,
            'hs_code' => '8708.30',
            'description' => 'Precision cast steel components.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'event_type' => 'DEPARTURE',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Tanjung Priok, Jakarta',
            'latitude' => -6.1018,
            'longitude' => 106.8827,
            'event_time' => Carbon::now()->subDays(4),
            'description' => 'Departed Jakarta on domestic coastal feeder.',
            'created_by_user_id' => $operator->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'event_type' => 'CHECKPOINT',
            'status' => 'IN_TRANSIT',
            'location_name' => 'Port of Tanjung Perak, Surabaya',
            'latitude' => -7.1983,
            'longitude' => 112.7336,
            'event_time' => Carbon::now()->subDays(1),
            'description' => 'Consolidating LCL containers at Surabaya international terminal.',
            'created_by_user_id' => $operator->id,
        ]);

        // Shipment 5: Air Freight express (Jakarta Airport to Los Angeles)
        $s5 = Shipment::create([
            'shipment_number' => 'JKC-2024-005',
            'user_id' => $customer1->id,
            'carrier_id' => $garuda->id,
            'origin_location_id' => $locCgk->id,
            'destination_location_id' => $locLax->id,
            'current_location_id' => $locCgk->id,
            'cargo_type' => 'AIR_FREIGHT',
            'weight_kg' => 1250.0,
            'volume_cbm' => 5.2,
            'expected_departure' => Carbon::now()->addHours(6),
            'expected_arrival' => Carbon::now()->addDays(2),
            'estimated_arrival' => Carbon::now()->addDays(2),
            'current_status' => Shipment::STATUS_BOOKED,
            'is_delayed' => false,
            'delay_hours' => 0.0,
            'delay_severity' => 'NONE',
            'notes' => 'Time-critical aerospace calibration instruments.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s5->id,
            'item_name' => 'Avionics Gyro Sensors',
            'quantity' => 10,
            'weight_kg' => 350.0,
            'volume_cbm' => 1.5,
            'hs_code' => '9014.20',
            'description' => 'High precision navigation avionics.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'event_type' => 'STATUS_CHANGE',
            'status' => 'BOOKED',
            'location_name' => 'Soekarno-Hatta Cargo Hub',
            'latitude' => -6.1256,
            'longitude' => 106.6559,
            'event_time' => Carbon::now()->subHours(10),
            'description' => 'Air cargo space confirmed on GA-088. Security screening cleared.',
            'created_by_user_id' => $operator->id,
        ]);

        // Shipment 6: Just Created
        $s6 = Shipment::create([
            'shipment_number' => 'JKC-2024-006',
            'user_id' => $customer2->id,
            'carrier_id' => $dhl->id,
            'origin_location_id' => $locJkt->id,
            'destination_location_id' => $locRtm->id,
            'current_location_id' => $locJkt->id,
            'cargo_type' => 'CONTAINER_FCL',
            'weight_kg' => 22000.0,
            'volume_cbm' => 60.0,
            'expected_departure' => Carbon::now()->addDays(2),
            'expected_arrival' => Carbon::now()->addDays(22),
            'estimated_arrival' => Carbon::now()->addDays(22),
            'current_status' => Shipment::STATUS_CREATED,
            'is_delayed' => false,
            'delay_hours' => 0.0,
            'delay_severity' => 'NONE',
            'notes' => 'Coffee bean export (Arabica Specialty Grade). Moisture-controlled container.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s6->id,
            'item_name' => 'Green Coffee Beans (Toraja Arabica)',
            'quantity' => 360,
            'weight_kg' => 21600.0,
            'volume_cbm' => 58.0,
            'hs_code' => '0901.11',
            'description' => 'GrainPro lined 60kg jute bags.',
        ]);

        TrackingEvent::create([
            'shipment_id' => $s6->id,
            'event_type' => 'STATUS_CHANGE',
            'status' => 'CREATED',
            'location_name' => 'Port of Tanjung Priok, Jakarta',
            'latitude' => -6.1018,
            'longitude' => 106.8827,
            'event_time' => Carbon::now()->subHours(4),
            'description' => 'Shipment booking created in JekCargo platform.',
            'created_by_user_id' => $admin->id,
        ]);

        // 6. Seed in-app notifications
        Notification::create([
            'user_id' => $customer1->id,
            'title' => '⚠️ Customs Exception Flagged on #JKC-2024-001',
            'message' => 'Your shipment has been flagged with CUSTOMS_HOLD in Singapore. Delay estimated at +28h.',
            'type' => 'DANGER',
            'link' => "/shipments/{$s1->id}",
            'is_read' => false,
        ]);
        Notification::create([
            'user_id' => $customer1->id,
            'title' => 'Shipment #JKC-2024-002 Successfully Delivered',
            'message' => 'Cargo arrived and delivered on schedule at Port of Shanghai.',
            'type' => 'SUCCESS',
            'link' => "/shipments/{$s2->id}",
            'is_read' => true,
        ]);
        Notification::create([
            'user_id' => $operator->id,
            'title' => 'New Exception Requires Attention',
            'message' => 'Shipment #JKC-2024-001 flagged with HIGH severity exception.',
            'type' => 'WARNING',
            'link' => "/shipments/{$s1->id}",
            'is_read' => false,
        ]);

        // 7. Seed sample audit logs
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'SHIPMENT_CREATED',
            'entity_type' => 'Shipment',
            'entity_id' => $s1->id,
            'new_values' => ['shipment_number' => 'JKC-2024-001', 'status' => 'CREATED'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'JekCargo Seeder Engine',
        ]);
        AuditLog::create([
            'user_id' => $operator->id,
            'action' => 'EXCEPTION_REPORTED',
            'entity_type' => 'ShipmentException',
            'entity_id' => 1,
            'new_values' => ['type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'JekCargo Seeder Engine',
        ]);

        $this->command->info('JekCargo database successfully seeded with realistic multi-modal demo data!');
    }
}
