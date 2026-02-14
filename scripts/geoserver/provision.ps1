param(
    [string]$GeoServerUrl = "http://localhost:8080/geoserver",
    [string]$Username = "admin",
    [string]$Password = "geoserver",
    [string]$Workspace = "sir_gre_ac",
    [string]$Datastore = "postgis_sir_gre_ac",
    [string]$DbHost = "127.0.0.1",
    [string]$DbPort = "5432",
    [string]$DbName = "sir_gre_ac",
    [string]$DbUser = "postgres",
    [string]$DbPassword = "",
    [string]$DbSchema = "public"
)

$pair = "{0}:{1}" -f $Username, $Password
$encoded = [Convert]::ToBase64String([Text.Encoding]::ASCII.GetBytes($pair))
$headers = @{
    Authorization = "Basic $encoded"
    "Content-Type" = "application/json"
}

function Invoke-GeoServerJson {
    param(
        [string]$Method,
        [string]$Url,
        [object]$Body = $null
    )

    if ($null -ne $Body) {
        $json = $Body | ConvertTo-Json -Depth 12
        return Invoke-RestMethod -Method $Method -Uri $Url -Headers $headers -Body $json
    }

    return Invoke-RestMethod -Method $Method -Uri $Url -Headers $headers
}

Write-Host "Checking workspace $Workspace..."
try {
    Invoke-GeoServerJson -Method GET -Url "$GeoServerUrl/rest/workspaces/$Workspace" | Out-Null
} catch {
    Write-Host "Creating workspace $Workspace..."
    Invoke-GeoServerJson -Method POST -Url "$GeoServerUrl/rest/workspaces" -Body @{
        workspace = @{ name = $Workspace }
    } | Out-Null
}

Write-Host "Checking datastore $Datastore..."
try {
    Invoke-GeoServerJson -Method GET -Url "$GeoServerUrl/rest/workspaces/$Workspace/datastores/$Datastore" | Out-Null
} catch {
    Write-Host "Creating datastore $Datastore..."
    Invoke-GeoServerJson -Method POST -Url "$GeoServerUrl/rest/workspaces/$Workspace/datastores" -Body @{
        dataStore = @{
            name = $Datastore
            type = "PostGIS"
            enabled = $true
            connectionParameters = @{
                entry = @(
                    @{ "@key" = "host"; '$' = $DbHost },
                    @{ "@key" = "port"; '$' = $DbPort },
                    @{ "@key" = "database"; '$' = $DbName },
                    @{ "@key" = "schema"; '$' = $DbSchema },
                    @{ "@key" = "user"; '$' = $DbUser },
                    @{ "@key" = "passwd"; '$' = $DbPassword },
                    @{ "@key" = "dbtype"; '$' = "postgis" }
                )
            }
        }
    } | Out-Null
}

Write-Host "GeoServer base provisioning done."
