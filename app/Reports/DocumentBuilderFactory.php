<?php

namespace App\Reports;

use App\Reports\CertificateBuilder;
use App\Reports\ClearanceBuilder;
use App\Reports\PermitBuilder;
use App\Reports\ProjectBuilder;
use App\Reports\CedulaBuilder;

class DocumentBuilderFactory
{
	const TYPE_CERTIFICATE = 'certificate';
	const TYPE_CLEARANCE = 'clearance';
	const TYPE_PERMIT = 'permit';
	const TYPE_PROJECT = 'project';
	const TYPE_CEDULA = 'cedula';

	public static function getInstance($type, $id)
	{
		if ($type == static::TYPE_CERTIFICATE) {
			return new CertificateBuilder($id);
		} elseif ($type == static::TYPE_CLEARANCE) {
			return new ClearanceBuilder($id);
		} elseif ($type == static::TYPE_PERMIT) {
			return new PermitBuilder($id);
		} elseif ($type == static::TYPE_PROJECT) {
			return new ProjectBuilder($id);
		} elseif ($type == static::TYPE_CEDULA) {
			return new CedulaBuilder($id);
		}

		return null;
	}

}
