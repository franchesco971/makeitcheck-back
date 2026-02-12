import * as React from 'react';
import { ControlLabel, Form, FormControl, FormGroup, Icon, IconButton, Input, InputPicker, Schema } from 'rsuite';
import { ItemDataType } from 'rsuite/lib/@types/common';
import FrenchDepartment from '../../../models/FrenchDepartment';
import FrenchRegion from '../../../models/FrenchRegion';
import Project from '../../../models/Project';
import LocationService from '../../../services/Location.service';

interface StepTwoProps {
    // handleLocationChange: (value: string, { target }: React.SyntheticEvent<HTMLElement>) => void
    // regions: InputPickerData[]
    // handleSelectRegion: (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => void
    // cleanRegion: () => void
    // selectedRegion: FrenchRegion
    // departments: InputPickerData[]
    // handleSelectDepartment: (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => void
    // cleanDepartment: () => void
    validateStep: (event: React.SyntheticEvent<Element, Event>, step: number, ref: React.MutableRefObject<any>, value?: boolean) => void
    project: Project,
    setProject: React.Dispatch<React.SetStateAction<Project>>
}

interface InputPickerData {
    label: string;
    value: string;
}

const StepTwo: React.FunctionComponent<StepTwoProps> = ({ 
    // handleLocationChange, 
    // regions, 
    // handleSelectRegion, 
    // cleanRegion, 
    // selectedRegion, 
    // departments, 
    // handleSelectDepartment ,
    // cleanDepartment,
    validateStep,
    project,
    setProject
}) => {
    const formRef = React.useRef()
    const [departments, setDepartments] = React.useState([] as InputPickerData[])
    const [regions, setRegions] = React.useState([] as InputPickerData[])
    const [selectedRegion, setSelectedRegion] = React.useState(new FrenchRegion)

    const handleSelectRegion = async (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => {
        let region = new FrenchRegion()
        region.id = item.value
        region.label = item.label

        setSelectedRegion(region)
        const departments = await LocationService.getDepartments(region.id)
        const tabDepartments = departments.map((department) => {
            return { label: department.label, value: department.id }
        })
        setDepartments(tabDepartments)
    }

    const cleanRegion = () => {
        setSelectedRegion(new FrenchRegion)
    }

    const cleanDepartment = () => {
        setProject({ ...project, ['location']: undefined })
    }

    const handleSelectDepartment = (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => {
        let department = new FrenchDepartment()
        department.id = item.value
        department.label = item.label
        department.region = selectedRegion
        if (project.location) {
            let location = project.location
            location.frenchDepartment = department
            // console.log(location)
            setProject({ ...project, ['location']: location })
        }

        // console.log(project)
    }

    const handleLocationChange = (value: string, { target }: React.SyntheticEvent<HTMLElement>) => {
        let { name } = target as HTMLInputElement
        let location = project.location
        location = { ...location, [name]: value }
        setProject({ ...project, ["location"]: location })

        // console.log(project)
    }

    const model = Schema.Model({
        regions: Schema.Types.NumberType().isRequired('La région est obligatoire'),
        departements: Schema.Types.NumberType().isRequired('Le departement est obligatoire'),
    })

    const defaultFormValue = {
        address: project.location?.address,
        city: project.location?.city,
        zipcode: project.location?.zipcode,
        regions: project.location?.frenchDepartment?.region.id,
        departements: project.location?.frenchDepartment?.id
    }

    const [formValue, setFormValue] = React.useState<Record<string, any>>(defaultFormValue)

    React.useEffect(() => {
        // console.log('stepone')
        async function init() {
            const regions = await LocationService.getRegions()
            const tabRegions = regions.map((region) => {
                return { label: region.label, value: region.id }
            })
            setRegions(tabRegions)
            // console.log(project)
            // setFormValue(project)
        }
        // console.log(formValue)
        init()
    }, [])

    React.useEffect(() => {
        // console.log('stepone id')
        async function init() {
            setFormValue(defaultFormValue)
            console.log(defaultFormValue)
            console.log(project)
            if (project.location?.frenchDepartment) {
                let region = project.location?.frenchDepartment.region
                let departments = await LocationService.getDepartments(region.id)
                let tabDepartments = departments.map((department) => {
                    return { label: department.label, value: department.id }
                })
                setDepartments(tabDepartments)
                setSelectedRegion(region)
            }
        }
        // console.log(formValue)
        init()
    }, [project.id])

    return (
        <>
            <h3>Adresse</h3>
            <Form ref={formRef} formValue={formValue} model={model} onChange={formValue => setFormValue(formValue)}>
                <FormGroup>
                    <ControlLabel>Adresse</ControlLabel>
                    {/* <Input /> */}
                    <FormControl name="address" onChange={handleLocationChange}></FormControl>
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Ville</ControlLabel>
                    {/* <Input /> */}
                    <FormControl name="city" onChange={handleLocationChange}></FormControl>
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Code postale</ControlLabel>
                    {/* <Input /> */}
                    <FormControl name="zipcode" onChange={handleLocationChange}></FormControl>
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Pays</ControlLabel>
                    <Input disabled value='France' />
                </FormGroup>
                <FormGroup>
                    <ControlLabel>Régions*</ControlLabel>
                    <FormControl name="regions" data={regions} style={{ width: 224 }} onSelect={handleSelectRegion} accepter={InputPicker} onClean={cleanRegion}>                        
                    </FormControl>
                </FormGroup>
                {selectedRegion.id &&
                    <>
                        <FormGroup>
                            <ControlLabel>Départements*</ControlLabel>
                            <FormControl
                                name="departements" data={departments} style={{ width: 224 }} onSelect={handleSelectDepartment} 
                                accepter={InputPicker} onClean={cleanDepartment}
                            ></FormControl>
                        </FormGroup>
                    </>
                }
                <IconButton onClick={(event: React.SyntheticEvent<Element, Event>) => validateStep(event, 1, formRef, false)} icon={<Icon icon="arrow-left" />} placement="left">
                    Retour
                </IconButton>
                <IconButton onClick={(event: React.SyntheticEvent<Element, Event>) => validateStep(event, 2, formRef)} icon={<Icon icon="arrow-right" />} placement="right">
                    Suivant
                </IconButton>
            </Form>
        </>
    );
}

export default StepTwo;