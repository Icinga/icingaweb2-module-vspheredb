<?php

// SPDX-FileCopyrightText: 2018 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Vspheredb\MappedClass;

use Icinga\Module\Vspheredb\DbObject\VCenter;

abstract class BaseMigrationEvent extends VmEvent
{
    /**
     * Get database fields for a migration event
     *
     * Migration-specific fields take precedence over generic VM event fields.
     *
     * @param VCenter $vCenter
     *
     * @return array<string, bool|int|string|null>
     */
    public function getDbData(VCenter $vCenter)
    {
        return array_replace(parent::getDbData($vCenter), $this->getMigrationDetails($vCenter));
    }

    protected function getMigrationDetails(VCenter $vCenter)
    {
        $data = [];

        if (isset($this->destHost->host->_) && strlen($this->destHost->host->_)) {
            $data['destination_host_uuid'] = $vCenter->makeBinaryGlobalUuid($this->destHost->host->_);
        }
        if (isset($this->destDatastore->datastore->_) && strlen($this->destDatastore->datastore->_)) {
            $data['destination_datastore_uuid'] = $vCenter->makeBinaryGlobalUuid($this->destDatastore->datastore->_);
        }

        return $data;
    }
}
