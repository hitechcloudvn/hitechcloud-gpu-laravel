<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Gpu\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Cloud GPU endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['PUT', '/service/{id}/vms/reboot', 'cloudGpu->upcloudReboot()', ''],
        ['PUT', '/service/{id}/vms/stop', 'cloudGpu->upcloudShutdown()', ''],
        ['PUT', '/service/{id}/vms/start', 'cloudGpu->upcloudStartup()', ''],
        ['GET', '/service/{id}/vms/firewall', 'cloudGpu->upcloudGetfirewallrule()', ''],
        ['POST', '/service/{id}/vms/firewall', 'cloudGpu->upcloudAddfirewallrule()', ''],
        ['DELETE', '/service/{id}/vms/firewall/{position}', 'cloudGpu->upcloudRemovefirewallrule()', ''],
        ['GET', '/service/{id}/templates', 'hiTechCloudAiFactory->templatesList()', ''],
        ['POST', '/service/{id}/templates', 'hiTechCloudAiFactory->templatesSave()', ''],
        ['GET', '/service/{id}/hitechcloud/mode', 'hiTechCloudAiFactory->hitechcloudMode()', ''],
        ['GET', '/service/{id}/hitechcloud/examples', 'hiTechCloudAiFactory->hitechcloudExamples()', ''],
        ['GET', '/service/{id}/hitechcloud/schema', 'hiTechCloudAiFactory->hitechcloudSchema()', ''],
        ['GET', '/service/{id}/instances', 'hiTechCloudAiFactory->instancesList()', ''],
        ['POST', '/service/{id}/instances', 'hiTechCloudAiFactory->instancesCreate()', ''],
        ['GET', '/service/{id}/instances/types', 'hiTechCloudAiFactory->instancesTypes()', ''],
        ['GET', '/service/{id}/instances/{instance_id}', 'hiTechCloudAiFactory->instancesGet()', ''],
        ['POST', '/service/{id}/instances/{instance_id}/update', 'hiTechCloudAiFactory->instancesUpdate()', ''],
        ['POST', '/service/{id}/instances/{instance_id}/restart', 'hiTechCloudAiFactory->instancesRestart()', ''],
        ['POST', '/service/{id}/instances/{instance_id}/delete', 'hiTechCloudAiFactory->instancesDelete()', 'dangerous'],
        ['GET', '/service/{id}/instance', 'hiTechCloudAiFactory->instanceGet()', ''],
        ['POST', '/service/{id}/instance/sync', 'hiTechCloudAiFactory->instanceSync()', ''],
        ['POST', '/service/{id}/instance/restart', 'hiTechCloudAiFactory->instanceRestart()', ''],
        ['POST', '/service/{id}/instance/update', 'hiTechCloudAiFactory->instanceUpdate()', ''],
        ['GET', '/service/{id}/sshkeys', 'hiTechCloudAiFactory->sshkeysList()', ''],
        ['POST', '/service/{id}/sshkeys', 'hiTechCloudAiFactory->sshkeysAdd()', ''],
        ['GET', '/service/{id}/sshkeys/{key_id}', 'hiTechCloudAiFactory->sshkeysGet()', ''],
        ['POST', '/service/{id}/sshkeys/{key_id}/delete', 'hiTechCloudAiFactory->sshkeysDelete()', 'dangerous'],
        ['POST', '/service/{id}/sshkeys/{key_id}/setdefault', 'hiTechCloudAiFactory->sshkeysDefault()', ''],
        ['GET', '/service/{id}/volumes', 'hiTechCloudAiFactory->volumesList()', ''],
        ['POST', '/service/{id}/volumes', 'hiTechCloudAiFactory->volumesCreate()', ''],
        ['GET', '/service/{id}/volumes/types', 'hiTechCloudAiFactory->volumesTypes()', ''],
        ['GET', '/service/{id}/volumes/{volume_id}', 'hiTechCloudAiFactory->volumesGet()', ''],
        ['POST', '/service/{id}/volumes/{volume_id}/delete', 'hiTechCloudAiFactory->volumesDelete()', 'dangerous'],
        ['GET', '/service/{id}/templates/featured', 'hiTechCloudAiFactory->templatesFeatured()', ''],
        ['GET', '/service/{id}/templates/{template_id}', 'hiTechCloudAiFactory->templatesGet()', ''],
        ['POST', '/service/{id}/templates/{template_id}/update', 'hiTechCloudAiFactory->templatesUpdate()', ''],
        ['POST', '/service/{id}/templates/{template_id}/delete', 'hiTechCloudAiFactory->templatesDelete()', 'dangerous'],
        ['GET', '/service/{id}/clusters', 'hiTechCloudAiFactory->clustersList()', ''],
        ['POST', '/service/{id}/clusters', 'hiTechCloudAiFactory->clustersCreate()', ''],
        ['GET', '/service/{id}/clusters/types', 'hiTechCloudAiFactory->clustersTypes()', ''],
        ['GET', '/service/{id}/cluster', 'hiTechCloudAiFactory->clusterGet()', ''],
        ['GET', '/service/{id}/clusters/{cluster_id}', 'hiTechCloudAiFactory->clustersGet()', ''],
        ['POST', '/service/{id}/clusters/{cluster_id}/delete', 'hiTechCloudAiFactory->clustersDelete()', 'dangerous'],
        ['GET', '/service/{id}/shadeform/status', 'shadeform->status()', ''],
        ['POST', '/service/{id}/shadeform/power', 'shadeform->power()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:gpu:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Cloud GPU API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudGpu::client()->...');

        return self::SUCCESS;
    }
}
