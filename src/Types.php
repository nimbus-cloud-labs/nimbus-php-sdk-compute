<?php

declare(strict_types=1);

namespace NimbusSdk\Compute;

enum BootDecision: string implements \JsonSerializable
{
    case OFFER = 'offer';
    case IGNORE = 'ignore';

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

final class BootLookupPayload implements \JsonSerializable
{
    public function __construct(
        public string $mac
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): BootLookupPayload
    {
        if (!array_key_exists('mac', $data)) {
            throw new \InvalidArgumentException('Missing required field mac');
        }
        $mac = (string) $data['mac'];
        return new BootLookupPayload(
            $mac
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['mac'] = $this->mac;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class BootLookupResponse implements \JsonSerializable
{
    public function __construct(
        public BootDecision $decision,
        public BootRegistryStatus $status,
        public ?string $bootScriptUrl = null,
        public ?string $bootImage = null,
        public ?string $pendingExpiresAt = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): BootLookupResponse
    {
        if (!array_key_exists('decision', $data)) {
            throw new \InvalidArgumentException('Missing required field decision');
        }
        $decision = BootDecision::from((string) $data['decision']);
        if (!array_key_exists('status', $data)) {
            throw new \InvalidArgumentException('Missing required field status');
        }
        $status = BootRegistryStatus::from((string) $data['status']);
        $bootScriptUrl = array_key_exists('bootScriptUrl', $data)
            ? (string) $data['bootScriptUrl']
            : null;
        $bootImage = array_key_exists('bootImage', $data)
            ? (string) $data['bootImage']
            : null;
        $pendingExpiresAt = array_key_exists('pendingExpiresAt', $data)
            ? (string) $data['pendingExpiresAt']
            : null;
        return new BootLookupResponse(
            $decision,
            $status,
            $bootScriptUrl,
            $bootImage,
            $pendingExpiresAt
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['decision'] = $this->decision->value;
        $data['status'] = $this->status->value;
        if ($this->bootScriptUrl !== null) {
            $data['bootScriptUrl'] = $this->bootScriptUrl;
        }
        if ($this->bootImage !== null) {
            $data['bootImage'] = $this->bootImage;
        }
        if ($this->pendingExpiresAt !== null) {
            $data['pendingExpiresAt'] = $this->pendingExpiresAt;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class BootRegistryEntry implements \JsonSerializable
{
    public function __construct(
        public string $mac,
        public BootRegistryStatus $status,
        public string $createdAt,
        public string $updatedAt,
        public ?string $bootImage = null,
        public ?string $bootScriptUrl = null,
        public ?string $pendingExpiresAt = null,
        public ?string $lastSeenAt = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): BootRegistryEntry
    {
        if (!array_key_exists('mac', $data)) {
            throw new \InvalidArgumentException('Missing required field mac');
        }
        $mac = (string) $data['mac'];
        if (!array_key_exists('status', $data)) {
            throw new \InvalidArgumentException('Missing required field status');
        }
        $status = BootRegistryStatus::from((string) $data['status']);
        $bootImage = array_key_exists('bootImage', $data)
            ? (string) $data['bootImage']
            : null;
        $bootScriptUrl = array_key_exists('bootScriptUrl', $data)
            ? (string) $data['bootScriptUrl']
            : null;
        $pendingExpiresAt = array_key_exists('pendingExpiresAt', $data)
            ? (string) $data['pendingExpiresAt']
            : null;
        $lastSeenAt = array_key_exists('lastSeenAt', $data)
            ? (string) $data['lastSeenAt']
            : null;
        if (!array_key_exists('createdAt', $data)) {
            throw new \InvalidArgumentException('Missing required field createdAt');
        }
        $createdAt = (string) $data['createdAt'];
        if (!array_key_exists('updatedAt', $data)) {
            throw new \InvalidArgumentException('Missing required field updatedAt');
        }
        $updatedAt = (string) $data['updatedAt'];
        return new BootRegistryEntry(
            $mac,
            $status,
            $createdAt,
            $updatedAt,
            $bootImage,
            $bootScriptUrl,
            $pendingExpiresAt,
            $lastSeenAt
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['mac'] = $this->mac;
        $data['status'] = $this->status->value;
        if ($this->bootImage !== null) {
            $data['bootImage'] = $this->bootImage;
        }
        if ($this->bootScriptUrl !== null) {
            $data['bootScriptUrl'] = $this->bootScriptUrl;
        }
        if ($this->pendingExpiresAt !== null) {
            $data['pendingExpiresAt'] = $this->pendingExpiresAt;
        }
        if ($this->lastSeenAt !== null) {
            $data['lastSeenAt'] = $this->lastSeenAt;
        }
        $data['createdAt'] = $this->createdAt;
        $data['updatedAt'] = $this->updatedAt;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

enum BootRegistryStatus: string implements \JsonSerializable
{
    case ACTIVE = 'active';
    case PENDING = 'pending';

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

final class BootRegistryUpsertPayload implements \JsonSerializable
{
    public function __construct(
        public ?string $bootImage = null,
        public ?string $bootScriptUrl = null,
        public ?string $status = null,
        public ?int $pendingTtlSeconds = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): BootRegistryUpsertPayload
    {
        $bootImage = array_key_exists('bootImage', $data)
            ? (string) $data['bootImage']
            : null;
        $bootScriptUrl = array_key_exists('bootScriptUrl', $data)
            ? (string) $data['bootScriptUrl']
            : null;
        $status = array_key_exists('status', $data)
            ? (string) $data['status']
            : null;
        $pendingTtlSeconds = array_key_exists('pendingTtlSeconds', $data)
            ? (int) $data['pendingTtlSeconds']
            : null;
        return new BootRegistryUpsertPayload(
            $bootImage,
            $bootScriptUrl,
            $status,
            $pendingTtlSeconds
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        if ($this->bootImage !== null) {
            $data['bootImage'] = $this->bootImage;
        }
        if ($this->bootScriptUrl !== null) {
            $data['bootScriptUrl'] = $this->bootScriptUrl;
        }
        if ($this->status !== null) {
            $data['status'] = $this->status;
        }
        if ($this->pendingTtlSeconds !== null) {
            $data['pendingTtlSeconds'] = $this->pendingTtlSeconds;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class BootstrapCredentialsBody implements \JsonSerializable
{
    public function __construct(
        public ?int $ttlSecs = null,
        public ?string $secret = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): BootstrapCredentialsBody
    {
        $ttlSecs = array_key_exists('ttlSecs', $data)
            ? (int) $data['ttlSecs']
            : null;
        $secret = array_key_exists('secret', $data)
            ? (string) $data['secret']
            : null;
        return new BootstrapCredentialsBody(
            $ttlSecs,
            $secret
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        if ($this->ttlSecs !== null) {
            $data['ttlSecs'] = $this->ttlSecs;
        }
        if ($this->secret !== null) {
            $data['secret'] = $this->secret;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class BootstrapCredentialsResponse implements \JsonSerializable
{
    public function __construct(
        public string $token,
        public string $expiresAt
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): BootstrapCredentialsResponse
    {
        if (!array_key_exists('token', $data)) {
            throw new \InvalidArgumentException('Missing required field token');
        }
        $token = (string) $data['token'];
        if (!array_key_exists('expiresAt', $data)) {
            throw new \InvalidArgumentException('Missing required field expiresAt');
        }
        $expiresAt = (string) $data['expiresAt'];
        return new BootstrapCredentialsResponse(
            $token,
            $expiresAt
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['token'] = $this->token;
        $data['expiresAt'] = $this->expiresAt;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateNetworkPayload implements \JsonSerializable
{
    public function __construct(
        public string $name,
        public CreateNetworkPayloadHostsList $hosts,
        public ?NetworkPolicyPayload $policy = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): CreateNetworkPayload
    {
        if (!array_key_exists('name', $data)) {
            throw new \InvalidArgumentException('Missing required field name');
        }
        $name = (string) $data['name'];
        if (!array_key_exists('hosts', $data)) {
            throw new \InvalidArgumentException('Missing required field hosts');
        }
        $hosts = CreateNetworkPayloadHostsList::fromArray(is_array($data['hosts']) ? $data['hosts'] : []);
        $policy = array_key_exists('policy', $data)
            ? NetworkPolicyPayload::fromArray(is_array($data['policy']) ? $data['policy'] : [])
            : null;
        return new CreateNetworkPayload(
            $name,
            $hosts,
            $policy
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name;
        $data['hosts'] = $this->hosts->toArray();
        if ($this->policy !== null) {
            $data['policy'] = $this->policy->toArray();
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateNetworkPayloadHostsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): CreateNetworkPayloadHostsList
    {
        return new CreateNetworkPayloadHostsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateNicPayload implements \JsonSerializable
{
    public function __construct(
        public string $vmId,
        public string $networkId,
        public string $mac,
        public CreateNicPayloadAllowedPortsList $allowedPorts,
        public CreateNicPayloadSecurityRulesList $securityRules,
        public ?string $hostId = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): CreateNicPayload
    {
        if (!array_key_exists('vmId', $data)) {
            throw new \InvalidArgumentException('Missing required field vmId');
        }
        $vmId = (string) $data['vmId'];
        if (!array_key_exists('networkId', $data)) {
            throw new \InvalidArgumentException('Missing required field networkId');
        }
        $networkId = (string) $data['networkId'];
        $hostId = array_key_exists('hostId', $data)
            ? (string) $data['hostId']
            : null;
        if (!array_key_exists('mac', $data)) {
            throw new \InvalidArgumentException('Missing required field mac');
        }
        $mac = (string) $data['mac'];
        if (!array_key_exists('allowedPorts', $data)) {
            throw new \InvalidArgumentException('Missing required field allowedPorts');
        }
        $allowedPorts = CreateNicPayloadAllowedPortsList::fromArray(is_array($data['allowedPorts']) ? $data['allowedPorts'] : []);
        if (!array_key_exists('securityRules', $data)) {
            throw new \InvalidArgumentException('Missing required field securityRules');
        }
        $securityRules = CreateNicPayloadSecurityRulesList::fromArray(is_array($data['securityRules']) ? $data['securityRules'] : []);
        return new CreateNicPayload(
            $vmId,
            $networkId,
            $mac,
            $allowedPorts,
            $securityRules,
            $hostId
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['vmId'] = $this->vmId;
        $data['networkId'] = $this->networkId;
        if ($this->hostId !== null) {
            $data['hostId'] = $this->hostId;
        }
        $data['mac'] = $this->mac;
        $data['allowedPorts'] = $this->allowedPorts->toArray();
        $data['securityRules'] = $this->securityRules->toArray();
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateNicPayloadAllowedPortsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): CreateNicPayloadAllowedPortsList
    {
        return new CreateNicPayloadAllowedPortsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateNicPayloadSecurityRulesList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): CreateNicPayloadSecurityRulesList
    {
        return new CreateNicPayloadSecurityRulesList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateVmInterfacePayload implements \JsonSerializable
{
    public function __construct(
        public string $networkId,
        public ?string $mac = null,
        public ?string $model = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): CreateVmInterfacePayload
    {
        if (!array_key_exists('networkId', $data)) {
            throw new \InvalidArgumentException('Missing required field networkId');
        }
        $networkId = (string) $data['networkId'];
        $mac = array_key_exists('mac', $data)
            ? (string) $data['mac']
            : null;
        $model = array_key_exists('model', $data)
            ? (string) $data['model']
            : null;
        return new CreateVmInterfacePayload(
            $networkId,
            $mac,
            $model
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['networkId'] = $this->networkId;
        if ($this->mac !== null) {
            $data['mac'] = $this->mac;
        }
        if ($this->model !== null) {
            $data['model'] = $this->model;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateVmPayload implements \JsonSerializable
{
    public function __construct(
        public string $shapeId,
        public ?CreateVmPayloadInterfacesList $interfaces = null,
        public ?CreateVmPayloadDisksList $disks = null,
        public ?CreateVmPayloadTagsMap $tags = null,
        public ?string $userData = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): CreateVmPayload
    {
        if (!array_key_exists('shapeId', $data)) {
            throw new \InvalidArgumentException('Missing required field shapeId');
        }
        $shapeId = (string) $data['shapeId'];
        $interfaces = array_key_exists('interfaces', $data)
            ? CreateVmPayloadInterfacesList::fromArray(is_array($data['interfaces']) ? $data['interfaces'] : [])
            : null;
        $disks = array_key_exists('disks', $data)
            ? CreateVmPayloadDisksList::fromArray(is_array($data['disks']) ? $data['disks'] : [])
            : null;
        $tags = array_key_exists('tags', $data)
            ? CreateVmPayloadTagsMap::fromArray(is_array($data['tags']) ? $data['tags'] : [])
            : null;
        $userData = array_key_exists('userData', $data)
            ? (string) $data['userData']
            : null;
        return new CreateVmPayload(
            $shapeId,
            $interfaces,
            $disks,
            $tags,
            $userData
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['shapeId'] = $this->shapeId;
        if ($this->interfaces !== null) {
            $data['interfaces'] = $this->interfaces->toArray();
        }
        if ($this->disks !== null) {
            $data['disks'] = $this->disks->toArray();
        }
        if ($this->tags !== null) {
            $data['tags'] = $this->tags->toArray();
        }
        if ($this->userData !== null) {
            $data['userData'] = $this->userData;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateVmPayloadDisksList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): CreateVmPayloadDisksList
    {
        return new CreateVmPayloadDisksList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateVmPayloadInterfacesList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): CreateVmPayloadInterfacesList
    {
        return new CreateVmPayloadInterfacesList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class CreateVmPayloadTagsMap implements \JsonSerializable
{
    /** @param array<string, mixed> $entries */
    public function __construct(public array $entries = [])
    {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): CreateVmPayloadTagsMap
    {
        return new CreateVmPayloadTagsMap($data);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->entries;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class DiskPayload implements \JsonSerializable
{
    public function __construct(
        public string $path,
        public ?string $bus = null,
        public ?int $sizeBytes = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): DiskPayload
    {
        if (!array_key_exists('path', $data)) {
            throw new \InvalidArgumentException('Missing required field path');
        }
        $path = (string) $data['path'];
        $bus = array_key_exists('bus', $data)
            ? (string) $data['bus']
            : null;
        $sizeBytes = array_key_exists('sizeBytes', $data)
            ? (int) $data['sizeBytes']
            : null;
        return new DiskPayload(
            $path,
            $bus,
            $sizeBytes
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['path'] = $this->path;
        if ($this->bus !== null) {
            $data['bus'] = $this->bus;
        }
        if ($this->sizeBytes !== null) {
            $data['sizeBytes'] = $this->sizeBytes;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class FailPayload implements \JsonSerializable
{
    public function __construct(
        public string $error
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): FailPayload
    {
        if (!array_key_exists('error', $data)) {
            throw new \InvalidArgumentException('Missing required field error');
        }
        $error = (string) $data['error'];
        return new FailPayload(
            $error
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['error'] = $this->error;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class GpuInfoPayload implements \JsonSerializable
{
    public function __construct(
        public int $index,
        public string $type,
        public ?int $availableVramKb = null,
        public ?int $totalVramKb = null,
        public ?int $totalVfs = null,
        public ?int $usedVfs = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): GpuInfoPayload
    {
        if (!array_key_exists('index', $data)) {
            throw new \InvalidArgumentException('Missing required field index');
        }
        $index = (int) $data['index'];
        if (!array_key_exists('type', $data)) {
            throw new \InvalidArgumentException('Missing required field type');
        }
        $type = (string) $data['type'];
        $availableVramKb = array_key_exists('availableVramKb', $data)
            ? (int) $data['availableVramKb']
            : null;
        $totalVramKb = array_key_exists('totalVramKb', $data)
            ? (int) $data['totalVramKb']
            : null;
        $totalVfs = array_key_exists('totalVfs', $data)
            ? (int) $data['totalVfs']
            : null;
        $usedVfs = array_key_exists('usedVfs', $data)
            ? (int) $data['usedVfs']
            : null;
        return new GpuInfoPayload(
            $index,
            $type,
            $availableVramKb,
            $totalVramKb,
            $totalVfs,
            $usedVfs
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['index'] = $this->index;
        $data['type'] = $this->type;
        if ($this->availableVramKb !== null) {
            $data['availableVramKb'] = $this->availableVramKb;
        }
        if ($this->totalVramKb !== null) {
            $data['totalVramKb'] = $this->totalVramKb;
        }
        if ($this->totalVfs !== null) {
            $data['totalVfs'] = $this->totalVfs;
        }
        if ($this->usedVfs !== null) {
            $data['usedVfs'] = $this->usedVfs;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class HeartbeatPayload implements \JsonSerializable
{
    public function __construct(
        public string $hostname,
        public int $totalMemory,
        public int $usedMemory,
        public int $physicalGpuCount,
        public HeartbeatPayloadGpusList $gpus,
        public HeartbeatPayloadVmsList $vms,
        public array $cpuTopology
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): HeartbeatPayload
    {
        if (!array_key_exists('hostname', $data)) {
            throw new \InvalidArgumentException('Missing required field hostname');
        }
        $hostname = (string) $data['hostname'];
        if (!array_key_exists('totalMemory', $data)) {
            throw new \InvalidArgumentException('Missing required field totalMemory');
        }
        $totalMemory = (int) $data['totalMemory'];
        if (!array_key_exists('usedMemory', $data)) {
            throw new \InvalidArgumentException('Missing required field usedMemory');
        }
        $usedMemory = (int) $data['usedMemory'];
        if (!array_key_exists('physicalGpuCount', $data)) {
            throw new \InvalidArgumentException('Missing required field physicalGpuCount');
        }
        $physicalGpuCount = (int) $data['physicalGpuCount'];
        if (!array_key_exists('gpus', $data)) {
            throw new \InvalidArgumentException('Missing required field gpus');
        }
        $gpus = HeartbeatPayloadGpusList::fromArray(is_array($data['gpus']) ? $data['gpus'] : []);
        if (!array_key_exists('vms', $data)) {
            throw new \InvalidArgumentException('Missing required field vms');
        }
        $vms = HeartbeatPayloadVmsList::fromArray(is_array($data['vms']) ? $data['vms'] : []);
        if (!array_key_exists('cpuTopology', $data)) {
            throw new \InvalidArgumentException('Missing required field cpuTopology');
        }
        $cpuTopology = is_array($data['cpuTopology']) ? $data['cpuTopology'] : [];
        return new HeartbeatPayload(
            $hostname,
            $totalMemory,
            $usedMemory,
            $physicalGpuCount,
            $gpus,
            $vms,
            $cpuTopology
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['hostname'] = $this->hostname;
        $data['totalMemory'] = $this->totalMemory;
        $data['usedMemory'] = $this->usedMemory;
        $data['physicalGpuCount'] = $this->physicalGpuCount;
        $data['gpus'] = $this->gpus->toArray();
        $data['vms'] = $this->vms->toArray();
        $data['cpuTopology'] = $this->cpuTopology;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class HeartbeatPayloadGpusList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): HeartbeatPayloadGpusList
    {
        return new HeartbeatPayloadGpusList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class HeartbeatPayloadVmsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): HeartbeatPayloadVmsList
    {
        return new HeartbeatPayloadVmsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class HostJobResponse implements \JsonSerializable
{
    public function __construct(
        public string $id,
        public array $job
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): HostJobResponse
    {
        if (!array_key_exists('id', $data)) {
            throw new \InvalidArgumentException('Missing required field id');
        }
        $id = (string) $data['id'];
        if (!array_key_exists('job', $data)) {
            throw new \InvalidArgumentException('Missing required field job');
        }
        $job = $data['job'];
        return new HostJobResponse(
            $id,
            $job
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['job'] = $this->job;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class HostShutdownResponse implements \JsonSerializable
{
    public function __construct(
        public HostShutdownResponseStopJobIdsList $stopJobIds
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): HostShutdownResponse
    {
        if (!array_key_exists('stopJobIds', $data)) {
            throw new \InvalidArgumentException('Missing required field stopJobIds');
        }
        $stopJobIds = HostShutdownResponseStopJobIdsList::fromArray(is_array($data['stopJobIds']) ? $data['stopJobIds'] : []);
        return new HostShutdownResponse(
            $stopJobIds
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['stopJobIds'] = $this->stopJobIds->toArray();
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class HostShutdownResponseStopJobIdsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): HostShutdownResponseStopJobIdsList
    {
        return new HostShutdownResponseStopJobIdsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class IdempotencyListResponse implements \JsonSerializable
{
    public function __construct(
        public IdempotencyListResponseRecordsList $records
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): IdempotencyListResponse
    {
        if (!array_key_exists('records', $data)) {
            throw new \InvalidArgumentException('Missing required field records');
        }
        $records = IdempotencyListResponseRecordsList::fromArray(is_array($data['records']) ? $data['records'] : []);
        return new IdempotencyListResponse(
            $records
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['records'] = $this->records->toArray();
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class IdempotencyListResponseRecordsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): IdempotencyListResponseRecordsList
    {
        return new IdempotencyListResponseRecordsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class IdempotencyRecord implements \JsonSerializable
{
    public function __construct(
        public string $principalUrn,
        public string $endpointScope,
        public string $idempotencyKey,
        public string $canonicalHash,
        public string $createdAt,
        public string $lastSeenAt,
        public string $expiresAt,
        public ?int $responseStatus = null,
        public ?string $jobId = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): IdempotencyRecord
    {
        if (!array_key_exists('principalUrn', $data)) {
            throw new \InvalidArgumentException('Missing required field principalUrn');
        }
        $principalUrn = (string) $data['principalUrn'];
        if (!array_key_exists('endpointScope', $data)) {
            throw new \InvalidArgumentException('Missing required field endpointScope');
        }
        $endpointScope = (string) $data['endpointScope'];
        if (!array_key_exists('idempotencyKey', $data)) {
            throw new \InvalidArgumentException('Missing required field idempotencyKey');
        }
        $idempotencyKey = (string) $data['idempotencyKey'];
        if (!array_key_exists('canonicalHash', $data)) {
            throw new \InvalidArgumentException('Missing required field canonicalHash');
        }
        $canonicalHash = (string) $data['canonicalHash'];
        $responseStatus = array_key_exists('responseStatus', $data)
            ? (int) $data['responseStatus']
            : null;
        $jobId = array_key_exists('jobId', $data)
            ? (string) $data['jobId']
            : null;
        if (!array_key_exists('createdAt', $data)) {
            throw new \InvalidArgumentException('Missing required field createdAt');
        }
        $createdAt = (string) $data['createdAt'];
        if (!array_key_exists('lastSeenAt', $data)) {
            throw new \InvalidArgumentException('Missing required field lastSeenAt');
        }
        $lastSeenAt = (string) $data['lastSeenAt'];
        if (!array_key_exists('expiresAt', $data)) {
            throw new \InvalidArgumentException('Missing required field expiresAt');
        }
        $expiresAt = (string) $data['expiresAt'];
        return new IdempotencyRecord(
            $principalUrn,
            $endpointScope,
            $idempotencyKey,
            $canonicalHash,
            $createdAt,
            $lastSeenAt,
            $expiresAt,
            $responseStatus,
            $jobId
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['principalUrn'] = $this->principalUrn;
        $data['endpointScope'] = $this->endpointScope;
        $data['idempotencyKey'] = $this->idempotencyKey;
        $data['canonicalHash'] = $this->canonicalHash;
        if ($this->responseStatus !== null) {
            $data['responseStatus'] = $this->responseStatus;
        }
        if ($this->jobId !== null) {
            $data['jobId'] = $this->jobId;
        }
        $data['createdAt'] = $this->createdAt;
        $data['lastSeenAt'] = $this->lastSeenAt;
        $data['expiresAt'] = $this->expiresAt;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class InterfacePayload implements \JsonSerializable
{
    public function __construct(
        public string $iface,
        public string $hostId
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): InterfacePayload
    {
        if (!array_key_exists('iface', $data)) {
            throw new \InvalidArgumentException('Missing required field iface');
        }
        $iface = (string) $data['iface'];
        if (!array_key_exists('hostId', $data)) {
            throw new \InvalidArgumentException('Missing required field hostId');
        }
        $hostId = (string) $data['hostId'];
        return new InterfacePayload(
            $iface,
            $hostId
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['iface'] = $this->iface;
        $data['hostId'] = $this->hostId;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class NetworkPolicyPayload implements \JsonSerializable
{
    public function __construct(
        public NetworkPolicyPayloadAllowedPortsList $allowedPorts,
        public NetworkPolicyPayloadAllowedMacsList $allowedMacs
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): NetworkPolicyPayload
    {
        if (!array_key_exists('allowedPorts', $data)) {
            throw new \InvalidArgumentException('Missing required field allowedPorts');
        }
        $allowedPorts = NetworkPolicyPayloadAllowedPortsList::fromArray(is_array($data['allowedPorts']) ? $data['allowedPorts'] : []);
        if (!array_key_exists('allowedMacs', $data)) {
            throw new \InvalidArgumentException('Missing required field allowedMacs');
        }
        $allowedMacs = NetworkPolicyPayloadAllowedMacsList::fromArray(is_array($data['allowedMacs']) ? $data['allowedMacs'] : []);
        return new NetworkPolicyPayload(
            $allowedPorts,
            $allowedMacs
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['allowedPorts'] = $this->allowedPorts->toArray();
        $data['allowedMacs'] = $this->allowedMacs->toArray();
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class NetworkPolicyPayloadAllowedMacsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): NetworkPolicyPayloadAllowedMacsList
    {
        return new NetworkPolicyPayloadAllowedMacsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class NetworkPolicyPayloadAllowedPortsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): NetworkPolicyPayloadAllowedPortsList
    {
        return new NetworkPolicyPayloadAllowedPortsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class NetworkProvisioningPayload implements \JsonSerializable
{
    public function __construct(
        public string $hostId,
        public string $networkId,
        public WireGuardInterfacePayload $interface
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): NetworkProvisioningPayload
    {
        if (!array_key_exists('hostId', $data)) {
            throw new \InvalidArgumentException('Missing required field hostId');
        }
        $hostId = (string) $data['hostId'];
        if (!array_key_exists('networkId', $data)) {
            throw new \InvalidArgumentException('Missing required field networkId');
        }
        $networkId = (string) $data['networkId'];
        if (!array_key_exists('interface', $data)) {
            throw new \InvalidArgumentException('Missing required field interface');
        }
        $interface = WireGuardInterfacePayload::fromArray(is_array($data['interface']) ? $data['interface'] : []);
        return new NetworkProvisioningPayload(
            $hostId,
            $networkId,
            $interface
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['hostId'] = $this->hostId;
        $data['networkId'] = $this->networkId;
        $data['interface'] = $this->interface->toArray();
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class NicSecurityRulePayload implements \JsonSerializable
{
    public function __construct(
        public RuleDirectionPayload $direction,
        public RuleProtocolPayload $protocol,
        public NicSecurityRulePayloadPortsList $ports,
        public RuleActionPayload $action,
        public ?string $remoteCidr = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): NicSecurityRulePayload
    {
        if (!array_key_exists('direction', $data)) {
            throw new \InvalidArgumentException('Missing required field direction');
        }
        $direction = RuleDirectionPayload::from((string) $data['direction']);
        if (!array_key_exists('protocol', $data)) {
            throw new \InvalidArgumentException('Missing required field protocol');
        }
        $protocol = RuleProtocolPayload::from((string) $data['protocol']);
        if (!array_key_exists('ports', $data)) {
            throw new \InvalidArgumentException('Missing required field ports');
        }
        $ports = NicSecurityRulePayloadPortsList::fromArray(is_array($data['ports']) ? $data['ports'] : []);
        $remoteCidr = array_key_exists('remoteCidr', $data)
            ? (string) $data['remoteCidr']
            : null;
        if (!array_key_exists('action', $data)) {
            throw new \InvalidArgumentException('Missing required field action');
        }
        $action = RuleActionPayload::from((string) $data['action']);
        return new NicSecurityRulePayload(
            $direction,
            $protocol,
            $ports,
            $action,
            $remoteCidr
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['direction'] = $this->direction->value;
        $data['protocol'] = $this->protocol->value;
        $data['ports'] = $this->ports->toArray();
        if ($this->remoteCidr !== null) {
            $data['remoteCidr'] = $this->remoteCidr;
        }
        $data['action'] = $this->action->value;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class NicSecurityRulePayloadPortsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): NicSecurityRulePayloadPortsList
    {
        return new NicSecurityRulePayloadPortsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class OperationError implements \JsonSerializable
{
    public function __construct(
        public string $message,
        public ?string $requiredAction = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): OperationError
    {
        if (!array_key_exists('message', $data)) {
            throw new \InvalidArgumentException('Missing required field message');
        }
        $message = (string) $data['message'];
        $requiredAction = array_key_exists('requiredAction', $data)
            ? (string) $data['requiredAction']
            : null;
        return new OperationError(
            $message,
            $requiredAction
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['message'] = $this->message;
        if ($this->requiredAction !== null) {
            $data['requiredAction'] = $this->requiredAction;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class OperationHandle implements \JsonSerializable
{
    public function __construct(
        public string $id,
        public array $status,
        public ?OperationMetadata $metadata = null,
        public ?OperationError $error = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): OperationHandle
    {
        if (!array_key_exists('id', $data)) {
            throw new \InvalidArgumentException('Missing required field id');
        }
        $id = (string) $data['id'];
        if (!array_key_exists('status', $data)) {
            throw new \InvalidArgumentException('Missing required field status');
        }
        $status = $data['status'];
        $metadata = array_key_exists('metadata', $data)
            ? OperationMetadata::fromArray(is_array($data['metadata']) ? $data['metadata'] : [])
            : null;
        $error = array_key_exists('error', $data)
            ? OperationError::fromArray(is_array($data['error']) ? $data['error'] : [])
            : null;
        return new OperationHandle(
            $id,
            $status,
            $metadata,
            $error
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['status'] = $this->status;
        if ($this->metadata !== null) {
            $data['metadata'] = $this->metadata->toArray();
        }
        if ($this->error !== null) {
            $data['error'] = $this->error->toArray();
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class OperationMetadata implements \JsonSerializable
{
    public function __construct(
        public ?string $vmId = null,
        public ?string $jobKind = null,
        public ?string $hostId = null,
        public ?string $initiatorUrn = null,
        public ?string $requiredAction = null,
        public ?string $resourceUrn = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): OperationMetadata
    {
        $vmId = array_key_exists('vmId', $data)
            ? (string) $data['vmId']
            : null;
        $jobKind = array_key_exists('jobKind', $data)
            ? (string) $data['jobKind']
            : null;
        $hostId = array_key_exists('hostId', $data)
            ? (string) $data['hostId']
            : null;
        $initiatorUrn = array_key_exists('initiatorUrn', $data)
            ? (string) $data['initiatorUrn']
            : null;
        $requiredAction = array_key_exists('requiredAction', $data)
            ? (string) $data['requiredAction']
            : null;
        $resourceUrn = array_key_exists('resourceUrn', $data)
            ? (string) $data['resourceUrn']
            : null;
        return new OperationMetadata(
            $vmId,
            $jobKind,
            $hostId,
            $initiatorUrn,
            $requiredAction,
            $resourceUrn
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        if ($this->vmId !== null) {
            $data['vmId'] = $this->vmId;
        }
        if ($this->jobKind !== null) {
            $data['jobKind'] = $this->jobKind;
        }
        if ($this->hostId !== null) {
            $data['hostId'] = $this->hostId;
        }
        if ($this->initiatorUrn !== null) {
            $data['initiatorUrn'] = $this->initiatorUrn;
        }
        if ($this->requiredAction !== null) {
            $data['requiredAction'] = $this->requiredAction;
        }
        if ($this->resourceUrn !== null) {
            $data['resourceUrn'] = $this->resourceUrn;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class PortRangePayload implements \JsonSerializable
{
    public function __construct(
        public int $from,
        public int $to
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): PortRangePayload
    {
        if (!array_key_exists('from', $data)) {
            throw new \InvalidArgumentException('Missing required field from');
        }
        $from = (int) $data['from'];
        if (!array_key_exists('to', $data)) {
            throw new \InvalidArgumentException('Missing required field to');
        }
        $to = (int) $data['to'];
        return new PortRangePayload(
            $from,
            $to
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['from'] = $this->from;
        $data['to'] = $this->to;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class PrivateNetworkPayload implements \JsonSerializable
{
    public function __construct(
        public string $id,
        public string $tenant,
        public string $name,
        public ?PrivateNetworkPayloadHostIdsList $hostIds = null,
        public ?NetworkPolicyPayload $policy = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): PrivateNetworkPayload
    {
        if (!array_key_exists('id', $data)) {
            throw new \InvalidArgumentException('Missing required field id');
        }
        $id = (string) $data['id'];
        if (!array_key_exists('tenant', $data)) {
            throw new \InvalidArgumentException('Missing required field tenant');
        }
        $tenant = (string) $data['tenant'];
        if (!array_key_exists('name', $data)) {
            throw new \InvalidArgumentException('Missing required field name');
        }
        $name = (string) $data['name'];
        $hostIds = array_key_exists('hostIds', $data)
            ? PrivateNetworkPayloadHostIdsList::fromArray(is_array($data['hostIds']) ? $data['hostIds'] : [])
            : null;
        $policy = array_key_exists('policy', $data)
            ? NetworkPolicyPayload::fromArray(is_array($data['policy']) ? $data['policy'] : [])
            : null;
        return new PrivateNetworkPayload(
            $id,
            $tenant,
            $name,
            $hostIds,
            $policy
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['tenant'] = $this->tenant;
        $data['name'] = $this->name;
        if ($this->hostIds !== null) {
            $data['hostIds'] = $this->hostIds->toArray();
        }
        if ($this->policy !== null) {
            $data['policy'] = $this->policy->toArray();
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class PrivateNetworkPayloadHostIdsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): PrivateNetworkPayloadHostIdsList
    {
        return new PrivateNetworkPayloadHostIdsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class RotateAgentCredentialsRequest implements \JsonSerializable
{
    public function __construct(
        public ?int $ttlSecs = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): RotateAgentCredentialsRequest
    {
        $ttlSecs = array_key_exists('ttlSecs', $data)
            ? (int) $data['ttlSecs']
            : null;
        return new RotateAgentCredentialsRequest(
            $ttlSecs
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        if ($this->ttlSecs !== null) {
            $data['ttlSecs'] = $this->ttlSecs;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

enum RuleActionPayload: string implements \JsonSerializable
{
    case ALLOW = 'allow';
    case DENY = 'deny';

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

enum RuleDirectionPayload: string implements \JsonSerializable
{
    case INGRESS = 'ingress';
    case EGRESS = 'egress';

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

enum RuleProtocolPayload: string implements \JsonSerializable
{
    case TCP = 'tcp';
    case UDP = 'udp';
    case ANY = 'any';

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

final class SwitchPayload implements \JsonSerializable
{
    public function __construct(
        public string $name,
        public string $hostId
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): SwitchPayload
    {
        if (!array_key_exists('name', $data)) {
            throw new \InvalidArgumentException('Missing required field name');
        }
        $name = (string) $data['name'];
        if (!array_key_exists('hostId', $data)) {
            throw new \InvalidArgumentException('Missing required field hostId');
        }
        $hostId = (string) $data['hostId'];
        return new SwitchPayload(
            $name,
            $hostId
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name;
        $data['hostId'] = $this->hostId;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class UpdateNetworkPayload implements \JsonSerializable
{
    public function __construct(
        public ?string $name = null,
        public ?UpdateNetworkPayloadHostsList $hosts = null,
        public ?NetworkPolicyPayload $policy = null,
        public ?bool $rotateKeys = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): UpdateNetworkPayload
    {
        $name = array_key_exists('name', $data)
            ? (string) $data['name']
            : null;
        $hosts = array_key_exists('hosts', $data)
            ? UpdateNetworkPayloadHostsList::fromArray(is_array($data['hosts']) ? $data['hosts'] : [])
            : null;
        $policy = array_key_exists('policy', $data)
            ? NetworkPolicyPayload::fromArray(is_array($data['policy']) ? $data['policy'] : [])
            : null;
        $rotateKeys = array_key_exists('rotateKeys', $data)
            ? (bool) $data['rotateKeys']
            : null;
        return new UpdateNetworkPayload(
            $name,
            $hosts,
            $policy,
            $rotateKeys
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        if ($this->name !== null) {
            $data['name'] = $this->name;
        }
        if ($this->hosts !== null) {
            $data['hosts'] = $this->hosts->toArray();
        }
        if ($this->policy !== null) {
            $data['policy'] = $this->policy->toArray();
        }
        if ($this->rotateKeys !== null) {
            $data['rotateKeys'] = $this->rotateKeys;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class UpdateNetworkPayloadHostsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): UpdateNetworkPayloadHostsList
    {
        return new UpdateNetworkPayloadHostsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VirtualNicPayload implements \JsonSerializable
{
    public function __construct(
        public string $id,
        public string $tenant,
        public string $networkId,
        public string $vmId,
        public string $mac,
        public ?string $hostId = null,
        public ?VirtualNicPayloadAllowedPortsList $allowedPorts = null,
        public ?VirtualNicPayloadSecurityRulesList $securityRules = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VirtualNicPayload
    {
        if (!array_key_exists('id', $data)) {
            throw new \InvalidArgumentException('Missing required field id');
        }
        $id = (string) $data['id'];
        if (!array_key_exists('tenant', $data)) {
            throw new \InvalidArgumentException('Missing required field tenant');
        }
        $tenant = (string) $data['tenant'];
        if (!array_key_exists('networkId', $data)) {
            throw new \InvalidArgumentException('Missing required field networkId');
        }
        $networkId = (string) $data['networkId'];
        if (!array_key_exists('vmId', $data)) {
            throw new \InvalidArgumentException('Missing required field vmId');
        }
        $vmId = (string) $data['vmId'];
        $hostId = array_key_exists('hostId', $data)
            ? (string) $data['hostId']
            : null;
        if (!array_key_exists('mac', $data)) {
            throw new \InvalidArgumentException('Missing required field mac');
        }
        $mac = (string) $data['mac'];
        $allowedPorts = array_key_exists('allowedPorts', $data)
            ? VirtualNicPayloadAllowedPortsList::fromArray(is_array($data['allowedPorts']) ? $data['allowedPorts'] : [])
            : null;
        $securityRules = array_key_exists('securityRules', $data)
            ? VirtualNicPayloadSecurityRulesList::fromArray(is_array($data['securityRules']) ? $data['securityRules'] : [])
            : null;
        return new VirtualNicPayload(
            $id,
            $tenant,
            $networkId,
            $vmId,
            $mac,
            $hostId,
            $allowedPorts,
            $securityRules
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['tenant'] = $this->tenant;
        $data['networkId'] = $this->networkId;
        $data['vmId'] = $this->vmId;
        if ($this->hostId !== null) {
            $data['hostId'] = $this->hostId;
        }
        $data['mac'] = $this->mac;
        if ($this->allowedPorts !== null) {
            $data['allowedPorts'] = $this->allowedPorts->toArray();
        }
        if ($this->securityRules !== null) {
            $data['securityRules'] = $this->securityRules->toArray();
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VirtualNicPayloadAllowedPortsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): VirtualNicPayloadAllowedPortsList
    {
        return new VirtualNicPayloadAllowedPortsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VirtualNicPayloadSecurityRulesList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): VirtualNicPayloadSecurityRulesList
    {
        return new VirtualNicPayloadSecurityRulesList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmCpuPinPayload implements \JsonSerializable
{
    public function __construct(
        public int $vcpu,
        public string $cpuset
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmCpuPinPayload
    {
        if (!array_key_exists('vcpu', $data)) {
            throw new \InvalidArgumentException('Missing required field vcpu');
        }
        $vcpu = (int) $data['vcpu'];
        if (!array_key_exists('cpuset', $data)) {
            throw new \InvalidArgumentException('Missing required field cpuset');
        }
        $cpuset = (string) $data['cpuset'];
        return new VmCpuPinPayload(
            $vcpu,
            $cpuset
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['vcpu'] = $this->vcpu;
        $data['cpuset'] = $this->cpuset;
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmInfoPayload implements \JsonSerializable
{
    public function __construct(
        public int $pid,
        public string $id,
        public int $memory,
        public ?VmInfoPayloadTagsMap $tags = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmInfoPayload
    {
        if (!array_key_exists('pid', $data)) {
            throw new \InvalidArgumentException('Missing required field pid');
        }
        $pid = (int) $data['pid'];
        if (!array_key_exists('id', $data)) {
            throw new \InvalidArgumentException('Missing required field id');
        }
        $id = (string) $data['id'];
        if (!array_key_exists('memory', $data)) {
            throw new \InvalidArgumentException('Missing required field memory');
        }
        $memory = (int) $data['memory'];
        $tags = array_key_exists('tags', $data)
            ? VmInfoPayloadTagsMap::fromArray(is_array($data['tags']) ? $data['tags'] : [])
            : null;
        return new VmInfoPayload(
            $pid,
            $id,
            $memory,
            $tags
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['pid'] = $this->pid;
        $data['id'] = $this->id;
        $data['memory'] = $this->memory;
        if ($this->tags !== null) {
            $data['tags'] = $this->tags->toArray();
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmInfoPayloadTagsMap implements \JsonSerializable
{
    /** @param array<string, mixed> $entries */
    public function __construct(public array $entries = [])
    {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmInfoPayloadTagsMap
    {
        return new VmInfoPayloadTagsMap($data);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->entries;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmInterfacePayload implements \JsonSerializable
{
    public function __construct(
        public string $networkId,
        public ?string $mac = null,
        public ?string $model = null,
        public ?string $tapName = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmInterfacePayload
    {
        if (!array_key_exists('networkId', $data)) {
            throw new \InvalidArgumentException('Missing required field networkId');
        }
        $networkId = (string) $data['networkId'];
        $mac = array_key_exists('mac', $data)
            ? (string) $data['mac']
            : null;
        $model = array_key_exists('model', $data)
            ? (string) $data['model']
            : null;
        $tapName = array_key_exists('tapName', $data)
            ? (string) $data['tapName']
            : null;
        return new VmInterfacePayload(
            $networkId,
            $mac,
            $model,
            $tapName
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['networkId'] = $this->networkId;
        if ($this->mac !== null) {
            $data['mac'] = $this->mac;
        }
        if ($this->model !== null) {
            $data['model'] = $this->model;
        }
        if ($this->tapName !== null) {
            $data['tapName'] = $this->tapName;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmMigrationRequestPayload implements \JsonSerializable
{
    public function __construct(
        public string $destinationHostId,
        public string $destinationUri,
        public ?string $migrationUri = null,
        public ?int $bandwidth = null,
        public ?int $flags = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmMigrationRequestPayload
    {
        if (!array_key_exists('destinationHostId', $data)) {
            throw new \InvalidArgumentException('Missing required field destinationHostId');
        }
        $destinationHostId = (string) $data['destinationHostId'];
        if (!array_key_exists('destinationUri', $data)) {
            throw new \InvalidArgumentException('Missing required field destinationUri');
        }
        $destinationUri = (string) $data['destinationUri'];
        $migrationUri = array_key_exists('migrationUri', $data)
            ? (string) $data['migrationUri']
            : null;
        $bandwidth = array_key_exists('bandwidth', $data)
            ? (int) $data['bandwidth']
            : null;
        $flags = array_key_exists('flags', $data)
            ? (int) $data['flags']
            : null;
        return new VmMigrationRequestPayload(
            $destinationHostId,
            $destinationUri,
            $migrationUri,
            $bandwidth,
            $flags
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['destinationHostId'] = $this->destinationHostId;
        $data['destinationUri'] = $this->destinationUri;
        if ($this->migrationUri !== null) {
            $data['migrationUri'] = $this->migrationUri;
        }
        if ($this->bandwidth !== null) {
            $data['bandwidth'] = $this->bandwidth;
        }
        if ($this->flags !== null) {
            $data['flags'] = $this->flags;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmPayload implements \JsonSerializable
{
    public function __construct(
        public string $id,
        public string $tenant,
        public string $shapeId,
        public VmResolvedShapePayload $shape,
        public ?string $hostId = null,
        public ?VmStatus $status = null,
        public ?VmPayloadInterfacesList $interfaces = null,
        public ?string $arch = null,
        public ?VmPayloadDisksList $disks = null,
        public ?int $cpuUnits = null,
        public ?float $sharedCoreMultiplier = null,
        public ?float $sharedCoreOvercommitRatio = null,
        public ?VmPayloadTagsMap $tags = null,
        public ?string $userData = null,
        public ?string $cpuset = null,
        public ?VmPayloadVcpuPinsList $vcpuPins = null,
        public ?int $numaNode = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmPayload
    {
        if (!array_key_exists('id', $data)) {
            throw new \InvalidArgumentException('Missing required field id');
        }
        $id = (string) $data['id'];
        if (!array_key_exists('tenant', $data)) {
            throw new \InvalidArgumentException('Missing required field tenant');
        }
        $tenant = (string) $data['tenant'];
        $hostId = array_key_exists('hostId', $data)
            ? (string) $data['hostId']
            : null;
        $status = array_key_exists('status', $data)
            ? VmStatus::from((string) $data['status'])
            : null;
        if (!array_key_exists('shapeId', $data)) {
            throw new \InvalidArgumentException('Missing required field shapeId');
        }
        $shapeId = (string) $data['shapeId'];
        $interfaces = array_key_exists('interfaces', $data)
            ? VmPayloadInterfacesList::fromArray(is_array($data['interfaces']) ? $data['interfaces'] : [])
            : null;
        $arch = array_key_exists('arch', $data)
            ? (string) $data['arch']
            : null;
        $disks = array_key_exists('disks', $data)
            ? VmPayloadDisksList::fromArray(is_array($data['disks']) ? $data['disks'] : [])
            : null;
        if (!array_key_exists('shape', $data)) {
            throw new \InvalidArgumentException('Missing required field shape');
        }
        $shape = VmResolvedShapePayload::fromArray(is_array($data['shape']) ? $data['shape'] : []);
        $cpuUnits = array_key_exists('cpuUnits', $data)
            ? (int) $data['cpuUnits']
            : null;
        $sharedCoreMultiplier = array_key_exists('sharedCoreMultiplier', $data)
            ? (float) $data['sharedCoreMultiplier']
            : null;
        $sharedCoreOvercommitRatio = array_key_exists('sharedCoreOvercommitRatio', $data)
            ? (float) $data['sharedCoreOvercommitRatio']
            : null;
        $tags = array_key_exists('tags', $data)
            ? VmPayloadTagsMap::fromArray(is_array($data['tags']) ? $data['tags'] : [])
            : null;
        $userData = array_key_exists('userData', $data)
            ? (string) $data['userData']
            : null;
        $cpuset = array_key_exists('cpuset', $data)
            ? (string) $data['cpuset']
            : null;
        $vcpuPins = array_key_exists('vcpuPins', $data)
            ? VmPayloadVcpuPinsList::fromArray(is_array($data['vcpuPins']) ? $data['vcpuPins'] : [])
            : null;
        $numaNode = array_key_exists('numaNode', $data)
            ? (int) $data['numaNode']
            : null;
        return new VmPayload(
            $id,
            $tenant,
            $shapeId,
            $shape,
            $hostId,
            $status,
            $interfaces,
            $arch,
            $disks,
            $cpuUnits,
            $sharedCoreMultiplier,
            $sharedCoreOvercommitRatio,
            $tags,
            $userData,
            $cpuset,
            $vcpuPins,
            $numaNode
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['id'] = $this->id;
        $data['tenant'] = $this->tenant;
        if ($this->hostId !== null) {
            $data['hostId'] = $this->hostId;
        }
        if ($this->status !== null) {
            $data['status'] = $this->status->value;
        }
        $data['shapeId'] = $this->shapeId;
        if ($this->interfaces !== null) {
            $data['interfaces'] = $this->interfaces->toArray();
        }
        if ($this->arch !== null) {
            $data['arch'] = $this->arch;
        }
        if ($this->disks !== null) {
            $data['disks'] = $this->disks->toArray();
        }
        $data['shape'] = $this->shape->toArray();
        if ($this->cpuUnits !== null) {
            $data['cpuUnits'] = $this->cpuUnits;
        }
        if ($this->sharedCoreMultiplier !== null) {
            $data['sharedCoreMultiplier'] = $this->sharedCoreMultiplier;
        }
        if ($this->sharedCoreOvercommitRatio !== null) {
            $data['sharedCoreOvercommitRatio'] = $this->sharedCoreOvercommitRatio;
        }
        if ($this->tags !== null) {
            $data['tags'] = $this->tags->toArray();
        }
        if ($this->userData !== null) {
            $data['userData'] = $this->userData;
        }
        if ($this->cpuset !== null) {
            $data['cpuset'] = $this->cpuset;
        }
        if ($this->vcpuPins !== null) {
            $data['vcpuPins'] = $this->vcpuPins->toArray();
        }
        if ($this->numaNode !== null) {
            $data['numaNode'] = $this->numaNode;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmPayloadDisksList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): VmPayloadDisksList
    {
        return new VmPayloadDisksList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmPayloadInterfacesList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): VmPayloadInterfacesList
    {
        return new VmPayloadInterfacesList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmPayloadTagsMap implements \JsonSerializable
{
    /** @param array<string, mixed> $entries */
    public function __construct(public array $entries = [])
    {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmPayloadTagsMap
    {
        return new VmPayloadTagsMap($data);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->entries;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmPayloadVcpuPinsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): VmPayloadVcpuPinsList
    {
        return new VmPayloadVcpuPinsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class VmResolvedShapePayload implements \JsonSerializable
{
    public function __construct(
        public int $memory,
        public int $vcpu,
        public int $cpuUnits,
        public ?float $sharedCoreMultiplier = null,
        public ?float $sharedCoreOvercommitRatio = null,
        public ?string $gpuType = null,
        public ?int $gpuVramKb = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): VmResolvedShapePayload
    {
        if (!array_key_exists('memory', $data)) {
            throw new \InvalidArgumentException('Missing required field memory');
        }
        $memory = (int) $data['memory'];
        if (!array_key_exists('vcpu', $data)) {
            throw new \InvalidArgumentException('Missing required field vcpu');
        }
        $vcpu = (int) $data['vcpu'];
        if (!array_key_exists('cpuUnits', $data)) {
            throw new \InvalidArgumentException('Missing required field cpuUnits');
        }
        $cpuUnits = (int) $data['cpuUnits'];
        $sharedCoreMultiplier = array_key_exists('sharedCoreMultiplier', $data)
            ? (float) $data['sharedCoreMultiplier']
            : null;
        $sharedCoreOvercommitRatio = array_key_exists('sharedCoreOvercommitRatio', $data)
            ? (float) $data['sharedCoreOvercommitRatio']
            : null;
        $gpuType = array_key_exists('gpuType', $data)
            ? (string) $data['gpuType']
            : null;
        $gpuVramKb = array_key_exists('gpuVramKb', $data)
            ? (int) $data['gpuVramKb']
            : null;
        return new VmResolvedShapePayload(
            $memory,
            $vcpu,
            $cpuUnits,
            $sharedCoreMultiplier,
            $sharedCoreOvercommitRatio,
            $gpuType,
            $gpuVramKb
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['memory'] = $this->memory;
        $data['vcpu'] = $this->vcpu;
        $data['cpuUnits'] = $this->cpuUnits;
        if ($this->sharedCoreMultiplier !== null) {
            $data['sharedCoreMultiplier'] = $this->sharedCoreMultiplier;
        }
        if ($this->sharedCoreOvercommitRatio !== null) {
            $data['sharedCoreOvercommitRatio'] = $this->sharedCoreOvercommitRatio;
        }
        if ($this->gpuType !== null) {
            $data['gpuType'] = $this->gpuType;
        }
        if ($this->gpuVramKb !== null) {
            $data['gpuVramKb'] = $this->gpuVramKb;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

enum VmStatus: string implements \JsonSerializable
{
    case STOPPED = 'stopped';
    case RUNNING = 'running';
    case STOPPING = 'stopping';
    case MIGRATING = 'migrating';
    case DELETING = 'deleting';

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

final class WireGuardInterfacePayload implements \JsonSerializable
{
    public function __construct(
        public string $name,
        public string $address,
        public string $privateKey,
        public string $publicKey,
        public ?int $listenPort = null,
        public ?WireGuardInterfacePayloadPeersList $peers = null,
        public ?WireGuardInterfacePayloadRoutesList $routes = null,
        public ?string $bridge = null,
        public ?string $tap = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): WireGuardInterfacePayload
    {
        if (!array_key_exists('name', $data)) {
            throw new \InvalidArgumentException('Missing required field name');
        }
        $name = (string) $data['name'];
        if (!array_key_exists('address', $data)) {
            throw new \InvalidArgumentException('Missing required field address');
        }
        $address = (string) $data['address'];
        $listenPort = array_key_exists('listenPort', $data)
            ? (int) $data['listenPort']
            : null;
        if (!array_key_exists('privateKey', $data)) {
            throw new \InvalidArgumentException('Missing required field privateKey');
        }
        $privateKey = (string) $data['privateKey'];
        if (!array_key_exists('publicKey', $data)) {
            throw new \InvalidArgumentException('Missing required field publicKey');
        }
        $publicKey = (string) $data['publicKey'];
        $peers = array_key_exists('peers', $data)
            ? WireGuardInterfacePayloadPeersList::fromArray(is_array($data['peers']) ? $data['peers'] : [])
            : null;
        $routes = array_key_exists('routes', $data)
            ? WireGuardInterfacePayloadRoutesList::fromArray(is_array($data['routes']) ? $data['routes'] : [])
            : null;
        $bridge = array_key_exists('bridge', $data)
            ? (string) $data['bridge']
            : null;
        $tap = array_key_exists('tap', $data)
            ? (string) $data['tap']
            : null;
        return new WireGuardInterfacePayload(
            $name,
            $address,
            $privateKey,
            $publicKey,
            $listenPort,
            $peers,
            $routes,
            $bridge,
            $tap
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['name'] = $this->name;
        $data['address'] = $this->address;
        if ($this->listenPort !== null) {
            $data['listenPort'] = $this->listenPort;
        }
        $data['privateKey'] = $this->privateKey;
        $data['publicKey'] = $this->publicKey;
        if ($this->peers !== null) {
            $data['peers'] = $this->peers->toArray();
        }
        if ($this->routes !== null) {
            $data['routes'] = $this->routes->toArray();
        }
        if ($this->bridge !== null) {
            $data['bridge'] = $this->bridge;
        }
        if ($this->tap !== null) {
            $data['tap'] = $this->tap;
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class WireGuardInterfacePayloadPeersList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): WireGuardInterfacePayloadPeersList
    {
        return new WireGuardInterfacePayloadPeersList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class WireGuardInterfacePayloadRoutesList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): WireGuardInterfacePayloadRoutesList
    {
        return new WireGuardInterfacePayloadRoutesList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class WireGuardPeerPayload implements \JsonSerializable
{
    public function __construct(
        public string $publicKey,
        public ?string $endpoint = null,
        public ?WireGuardPeerPayloadAllowedIpsList $allowedIps = null
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): WireGuardPeerPayload
    {
        if (!array_key_exists('publicKey', $data)) {
            throw new \InvalidArgumentException('Missing required field publicKey');
        }
        $publicKey = (string) $data['publicKey'];
        $endpoint = array_key_exists('endpoint', $data)
            ? (string) $data['endpoint']
            : null;
        $allowedIps = array_key_exists('allowedIps', $data)
            ? WireGuardPeerPayloadAllowedIpsList::fromArray(is_array($data['allowedIps']) ? $data['allowedIps'] : [])
            : null;
        return new WireGuardPeerPayload(
            $publicKey,
            $endpoint,
            $allowedIps
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = [];
        $data['publicKey'] = $this->publicKey;
        if ($this->endpoint !== null) {
            $data['endpoint'] = $this->endpoint;
        }
        if ($this->allowedIps !== null) {
            $data['allowedIps'] = $this->allowedIps->toArray();
        }
        return $data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class WireGuardPeerPayloadAllowedIpsList implements \JsonSerializable
{
    /** @param array<int, mixed> $items */
    public function __construct(public array $items = [])
    {
    }

    /** @param array<int, mixed> $data */
    public static function fromArray(array $data): WireGuardPeerPayloadAllowedIpsList
    {
        return new WireGuardPeerPayloadAllowedIpsList(array_values($data));
    }

    /** @return array<int, mixed> */
    public function toArray(): array
    {
        return $this->items;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}

final class Types
{
}
