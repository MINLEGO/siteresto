<?php

namespace modele\metier;

/**
 * Type de cuisine proposé par des restaurants
 */
class TypeCuisine {
    private int $idTC;
    private string $libelleTC;

    function __construct(int $idTC, string $libelleTC) {
        $this->idTC = $idTC;
        $this->libelleTC = $libelleTC;
    }

    function getIdTC(): int {
        return $this->idTC;
    }

    function getLibelleTC(): string {
        return $this->libelleTC;
    }
}
