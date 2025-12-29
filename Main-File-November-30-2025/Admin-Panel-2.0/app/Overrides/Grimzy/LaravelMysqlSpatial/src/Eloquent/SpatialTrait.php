<?php

namespace Grimzy\LaravelMysqlSpatial\Eloquent;

/**
 * Minimal stub implementation of SpatialTrait to avoid fatal errors when the full package
 * cannot be installed on this Laravel version. This stub implements only the basic
 * methods needed for safe runtime access; it's intentionally lightweight.
 */
trait SpatialTrait
{
    /**
     * Return spatial fields if defined on the model, otherwise an empty array.
     *
     * @return array
     */
    public function getSpatialFields()
    {
        if (property_exists($this, 'spatialFields')) {
            return (array) $this->spatialFields;
        }

        return [];
    }

    /**
     * Check if a geometry column is allowed.
     */
    public function isColumnAllowed($geometryColumn)
    {
        return in_array($geometryColumn, $this->getSpatialFields());
    }

    /**
     * Safe no-op scopes to avoid errors when spatial scopes are invoked.
     * They return the received query unmodified.
     */
    public function scopeWithin($query, $geometryColumn, $polygon)
    {
        return $query;
    }

    public function scopeDistance($query, $geometryColumn, $geometry, $distance)
    {
        return $query;
    }

    public function scopeDistanceSphere($query, $geometryColumn, $geometry, $distance)
    {
        return $query;
    }

    public function scopeComparison($query, $geometryColumn, $geometry, $relationship)
    {
        return $query;
    }

    // Additional lightweight helpers can be added here if needed.
}
